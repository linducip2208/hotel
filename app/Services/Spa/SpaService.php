<?php

namespace App\Services\Spa;

use App\Models\Folio;
use App\Models\SpaAppointment;
use App\Models\SpaTreatment;
use App\Services\Fo\FolioService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SpaService
{
    public function __construct(protected FolioService $folioSvc) {}

    public function book(array $data): SpaAppointment
    {
        return DB::transaction(function () use ($data) {
            $treatment = SpaTreatment::findOrFail($data['treatment_id']);
            $start = Carbon::parse($data['start_at']);
            $end = $start->copy()->addMinutes($treatment->duration_minutes);

            // HH-FIX: cegah double-booking therapist/cabin yang tumpang tindih.
            foreach (['therapist_id', 'cabin_id'] as $col) {
                if (empty($data[$col])) {
                    continue;
                }
                $clash = SpaAppointment::where('property_id', $treatment->property_id)
                    ->where($col, $data[$col])
                    ->whereIn('status', ['booked', 'in_progress'])
                    ->where('start_at', '<', $end)
                    ->where('end_at', '>', $start)
                    ->exists();
                if ($clash) {
                    throw new \RuntimeException('Slot sudah terisi untuk '.str_replace('_id', '', $col).' pada jam tersebut.');
                }
            }

            return SpaAppointment::create([
                'property_id' => $treatment->property_id,
                'treatment_id' => $treatment->id,
                'therapist_id' => $data['therapist_id'] ?? null,
                'cabin_id' => $data['cabin_id'] ?? null,
                'guest_id' => $data['guest_id'] ?? null,
                'reservation_id' => $data['reservation_id'] ?? null,
                'folio_id' => $data['folio_id'] ?? null,
                'start_at' => $start,
                'end_at' => $end,
                'status' => 'booked',
                'price' => $data['price'] ?? $treatment->price,
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    public function cancel(SpaAppointment $a): void
    {
        if (in_array($a->status, ['completed', 'cancelled'], true)) {
            return;
        }
        $a->update(['status' => 'cancelled']);
    }

    public function complete(SpaAppointment $a): void
    {
        $a->update(['status' => 'completed']);

        if ($a->folio_id) {
            $folio = Folio::find($a->folio_id);
            if ($folio) {
                $this->folioSvc->postCharge($folio, [
                    'description' => 'Spa: '.$a->treatment?->name,
                    'category' => 'spa',
                    'amount' => $a->price,
                    'tax_code' => 'PPN_OUT',
                    'is_taxable' => true,
                    'source_type' => 'spa_appointment',
                    'source_ref' => (string) $a->id,
                ]);
            }
        }
    }
}
