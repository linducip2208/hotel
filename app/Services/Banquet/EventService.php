<?php

namespace App\Services\Banquet;

use App\Models\Event;
use App\Models\EventMenuItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EventService
{
    public function create(array $data): Event
    {
        return DB::transaction(function () use ($data) {
            // HH-FIX: tolak double-booking venue (ruang + tanggal + jam tumpang tindih).
            if (! empty($data['function_room_id']) && ! empty($data['event_date']) && ! empty($data['start_time']) && ! empty($data['end_time'])) {
                $clash = Event::where('function_room_id', $data['function_room_id'])
                    ->whereDate('event_date', $data['event_date'])
                    ->whereNotIn('status', ['cancelled'])
                    ->where('start_time', '<', $data['end_time'])
                    ->where('end_time', '>', $data['start_time'])
                    ->exists();
                if ($clash) {
                    throw new \RuntimeException('Ruangan sudah dibooking pada tanggal dan jam tersebut.');
                }
            }
            $event = Event::create($data + [
                'event_no' => 'EVT-'.now()->format('Ym').'-'.Str::upper(Str::random(5)),
                'status' => 'inquiry',
            ]);
            $this->recalculateTotal($event);

            return $event->fresh();
        });
    }

    public function addMenuItem(Event $event, array $item): EventMenuItem
    {
        // HH-FIX: terima 'quantity' (API) maupun 'qty' (panel) demi kompatibilitas.
        $qty = (int) ($item['qty'] ?? $item['quantity'] ?? 0);
        $line = EventMenuItem::create([
            'event_id' => $event->id,
            'name' => $item['name'],
            'qty' => $qty,
            'unit_price' => $item['unit_price'],
            'subtotal' => $qty * $item['unit_price'],
        ]);
        $this->recalculateTotal($event->fresh());

        return $line;
    }

    public function recalculateTotal(Event $event): void
    {
        $event->fnb_total = (float) $event->menuItems()->sum('subtotal');
        $event->grand_total = (float) $event->venue_rate + (float) $event->fnb_total + (float) $event->addons_total;
        $event->balance = $event->grand_total - $event->deposit_paid;
        $event->save();
    }

    /**
     * Generate Banquet Event Order (BEO) — printable summary.
     */
    public function generateBeo(Event $event): array
    {
        return [
            'event' => $event,
            'function_room' => $event->functionRoom,
            'menu_items' => $event->menuItems,
            'av_equipment' => $event->av_equipment,
            'expected_attendees' => $event->expected_attendees,
            'setup' => $event->setup,
            'totals' => [
                'venue' => $event->venue_rate,
                'fnb' => $event->fnb_total,
                'addons' => $event->addons_total,
                'grand_total' => $event->grand_total,
                'deposit_paid' => $event->deposit_paid,
                'balance' => $event->balance,
            ],
        ];
    }
}
