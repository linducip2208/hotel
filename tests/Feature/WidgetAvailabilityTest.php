<?php

use App\Models\Inventory;
use App\Models\Property;
use App\Models\Rate;
use App\Models\RatePlan;
use App\Models\RoomType;
use App\Models\User;
use App\Services\Fo\PricingService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Widget Hotel', 'slug' => 'widget-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);

    $this->roomType = RoomType::create([
        'property_id' => $this->property->id,
        'code' => 'DLX', 'name' => 'Deluxe', 'slug' => 'deluxe',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);

    $this->plan = RatePlan::create([
        'property_id' => $this->property->id,
        'code' => 'BAR', 'name' => 'Best Available Rate', 'is_active' => true,
    ]);

    // API routes don't run the ResolveCurrentProperty middleware in tests,
    // so bind the property the way the middleware would.
    app()->instance('current_property', $this->property);

    $this->user = User::create([
        'name' => 'Widget Admin', 'email' => 'widget-admin@x.com',
        'password' => 'password-password', 'property_id' => $this->property->id,
    ]);
    $this->actingAs($this->user, 'sanctum');
});

it('returns per-date availability and price for a room type via the widget', function () {
    $month = now()->addMonths(2)->startOfMonth();
    $date = $month->copy()->addDays(4)->toDateString();

    Inventory::create([
        'property_id' => $this->property->id,
        'room_type_id' => $this->roomType->id,
        'date' => $date,
        'total' => 10, 'sold' => 3, 'blocked' => 0,
        'out_of_order' => 0, 'overbooking_allowance' => 0,
    ]);

    Rate::create([
        'property_id' => $this->property->id,
        'room_type_id' => $this->roomType->id,
        'rate_plan_id' => $this->plan->id,
        'date' => $date,
        'amount' => 750000,
    ]);

    $r = $this->get(route('widget.availability', ['month' => $month->format('Y-m')]));

    $r->assertOk();
    $r->assertSee($this->property->name);

    $calendar = $r->viewData('calendar');
    expect($calendar['days'])->toHaveKey($date);

    $day = $calendar['days'][$date];
    expect($day['available'])->toBe(7)
        ->and((float) $day['lowest_rate'])->toBe(750000.0);

    // Price is rendered per date in the widget grid.
    $r->assertSee('Rp750.000', false);
});

it('rejects invalid dates', function () {
    // Widget month param: must be rejected gracefully, never a 500.
    $bad = $this->get(route('widget.availability', ['month' => 'bukan-tanggal']));
    expect($bad->status())->toBeLessThan(500, 'Widget must reject an invalid month instead of crashing, got '.$bad->status());

    // API: check-out before check-in.
    $in = now()->addDays(5)->toDateString();
    $out = now()->addDays(3)->toDateString();
    $this->getJson("/api/v1/availability?check_in={$in}&check_out={$out}&adults=1")
        ->assertStatus(422);

    // API: missing dates.
    $this->getJson('/api/v1/availability')->assertStatus(422);
});

it('falls back to base_rate when the property has no rates', function () {
    expect(Rate::count())->toBe(0);

    $in = now()->addDays(10)->toDateString();
    $out = now()->addDays(12)->toDateString();

    $r = $this->getJson("/api/v1/availability?check_in={$in}&check_out={$out}&adults=1");
    $r->assertOk();

    $row = collect($r->json('data'))->firstWhere('id', $this->roomType->id);
    expect($row)->not->toBeNull();
    expect((float) $row['from_total'])->toBe(500000.0 * 2);

    // Same fallback contract at the pricing-engine level.
    $quote = app(PricingService::class)->quote(
        $this->property, $this->roomType->id, $this->plan->id,
        Carbon::parse($in), Carbon::parse($out),
    );
    expect($quote['room_total'])->toBe(500000.0 * 2)
        ->and(collect($quote['nightly'])->every(fn ($n) => $n['from_fallback'] === true))->toBeTrue();
});
