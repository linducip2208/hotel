<?php

use App\Models\Pb1Rate;
use App\Models\Property;
use App\Services\Accounting\Pb1Calculator;

it('uses the active regional rate and defaults to 10%', function () {
    $jk = Property::create(['name' => 'JK', 'slug' => 'jk-pb1', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);
    $ba = Property::create(['name' => 'BA', 'slug' => 'ba-pb1', 'region_code' => 'ID-BA', 'total_rooms' => 5, 'is_active' => true]);
    Pb1Rate::create(['region_code' => 'ID-JK', 'region_name' => 'DKI Jakarta', 'rate' => 10.000, 'is_active' => true, 'effective_from' => now()->subYear()->toDateString()]);

    $calc = app(Pb1Calculator::class);
    expect($calc->rate($jk))->toBe(10.0)
        ->and($calc->calculate($jk, 1000000))->toBe(100000.0)
        ->and($calc->rate($ba))->toBe(10.0); // default bila tidak ada tarif aktif
});

it('prefers the newest effective rate and ignores expired ones', function () {
    $p = Property::create(['name' => 'BD', 'slug' => 'bd-pb1', 'region_code' => 'ID-BD', 'total_rooms' => 5, 'is_active' => true]);
    Pb1Rate::create(['region_code' => 'ID-BD', 'region_name' => 'Bandung', 'rate' => 8.000, 'is_active' => true, 'effective_from' => now()->subYears(2)->toDateString(), 'effective_until' => now()->subYear()->toDateString()]);
    Pb1Rate::create(['region_code' => 'ID-BD', 'region_name' => 'Bandung', 'rate' => 12.000, 'is_active' => true, 'effective_from' => now()->subMonth()->toDateString()]);

    expect(app(Pb1Calculator::class)->calculate($p, 1000000))->toBe(120000.0);
});
