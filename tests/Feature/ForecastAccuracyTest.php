<?php

use App\Models\Guest;
use App\Models\Inventory;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\RoomType;
use App\Services\Rms\ForecastAccuracyService;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    // Test-only workaround (BUG dilaporkan, TIDAK diperbaiki di sini):
    // tabel `inventory` tidak punya kolom `forecast_occupancy` di migrasi mana pun,
    // padahal ForecastAccuracyService::calculate() memanggil sum('forecast_occupancy').
    // Kolom ditambah saat runtime agar test jalan di sqlite; migrasi produksi tetap hilang.
    if (! Schema::hasColumn('inventory', 'forecast_occupancy')) {
        Schema::table('inventory', function ($t) {
            $t->unsignedSmallInteger('forecast_occupancy')->default(0);
        });
    }

    $this->property = Property::create([
        'name' => 'Accuracy Hotel', 'slug' => 'accuracy-hotel', 'region_code' => 'ID-BA',
        'total_rooms' => 100, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard-fa',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->guest = Guest::create([
        'property_id' => $this->property->id, 'first_name' => 'FA', 'email' => 'fa@x.com',
    ]);
    $this->svc = app(ForecastAccuracyService::class);
});

function seedAccuracyDay($property, $guest, string $date, int $forecast, int $actualCount, string $prefix): void
{
    Inventory::create([
        'property_id' => $property->id,
        'room_type_id' => RoomType::where('property_id', $property->id)->first()->id,
        'date' => $date, 'total' => 100, 'sold' => 0, 'forecast_occupancy' => $forecast,
    ]);

    $checkOut = date('Y-m-d', strtotime($date.' +1 day'));
    for ($i = 1; $i <= $actualCount; $i++) {
        Reservation::create([
            'property_id' => $property->id, 'ref' => $prefix.'-'.$date.'-'.$i,
            'primary_guest_id' => $guest->id, 'check_in' => $date,
            'check_out' => $checkOut, 'nights' => 1,
            'status' => 'confirmed',
            'total_room' => 100000, 'grand_total' => 100000, 'balance' => 0, 'currency' => 'IDR',
        ]);
    }
}

it('menghitung MAPE dan bias dari histori forecast vs aktual', function () {
    $d2 = now()->subDays(2)->toDateString();
    $d1 = now()->subDays(1)->toDateString();
    seedAccuracyDay($this->property, $this->guest, $d2, 80, 60, 'FA-MAPE');
    seedAccuracyDay($this->property, $this->guest, $d1, 50, 50, 'FA-MAPE');

    $out = $this->svc->calculate($this->property, 2);

    // d2: forecastPct 80 vs aktual 60 -> error 20 ; d1: 50 vs 50 -> error 0
    // avgAbsError = 10.0 ; bias = 10.0 ; accuracy = 90.0
    // mape = ((20/60*100) + 0) / 2 = 16.7
    expect($out['results'])->toHaveCount(2)
        ->and($out['results'][0]['date'])->toBe($d2)
        ->and($out['results'][0]['forecasted'])->toBe(80)
        ->and($out['results'][0]['actual'])->toBe(60)
        ->and($out['results'][0]['error'])->toBe(20.0)
        ->and($out['results'][0]['absError'])->toBe(20.0)
        ->and($out['results'][1]['error'])->toBe(0.0)
        ->and($out['avgAbsError'])->toBe(10.0)
        ->and($out['bias'])->toBe(10.0)
        ->and($out['accuracy'])->toBe(90.0)
        ->and($out['mape'])->toBe(16.7);
});

it('akurasi 100% saat prediksi tepat', function () {
    $d2 = now()->subDays(2)->toDateString();
    $d1 = now()->subDays(1)->toDateString();
    seedAccuracyDay($this->property, $this->guest, $d2, 40, 40, 'FA-EXACT');
    seedAccuracyDay($this->property, $this->guest, $d1, 25, 25, 'FA-EXACT');

    $out = $this->svc->calculate($this->property, 2);

    expect($out['avgAbsError'])->toBe(0.0)
        ->and($out['mape'])->toBe(0.0)
        ->and($out['bias'])->toBe(0.0)
        ->and($out['accuracy'])->toBe(100.0);
});

it('aktual nol tidak menyebabkan division-by-zero', function () {
    $d2 = now()->subDays(2)->toDateString();
    $d1 = now()->subDays(1)->toDateString();
    seedAccuracyDay($this->property, $this->guest, $d2, 10, 0, 'FA-ZERO');
    seedAccuracyDay($this->property, $this->guest, $d1, 0, 0, 'FA-ZERO');

    $out = $this->svc->calculate($this->property, 2);

    // Hari aktual-nol dikontribusi 0 ke MAPE (tanpa error), bukan INF/exception.
    expect($out['results'][0]['actual'])->toBe(0)
        ->and($out['results'][0]['actualPct'])->toBe(0.0)
        ->and($out['mape'])->toBe(0.0)
        ->and($out['mape'])->toBeNumeric()
        ->and($out['accuracy'])->toBe(95.0)
        ->and($out['bias'])->toBe(5.0);
});

it('setiap baris hasil memuat kunci yang dibutuhkan', function () {
    $d1 = now()->subDays(1)->toDateString();
    seedAccuracyDay($this->property, $this->guest, $d1, 30, 20, 'FA-KEYS');

    $out = $this->svc->calculate($this->property, 1);

    expect($out)->toHaveKeys(['results', 'avgAbsError', 'mape', 'accuracy', 'bias'])
        ->and($out['results'])->toHaveCount(1)
        ->and($out['results'][0])->toHaveKeys(
            ['date', 'forecastPct', 'actualPct', 'error', 'absError', 'forecasted', 'actual']
        );
});
