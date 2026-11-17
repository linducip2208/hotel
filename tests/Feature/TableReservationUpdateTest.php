<?php

/*
 * TableReservationUpdateTest — audit Phase 1, update/cancel reservasi meja.
 *
 * Sources read:
 *  - App\Http\Controllers\Panel\Pos\TableReservationController::update
 *  - App\Http\Controllers\Panel\Pos\TableReservationController::cancel
 *  - App\Services\Pos\TableReservationService::reserve (clash-check + end_time)
 *  - App\Services\Pos\TableReservationService::findAvailable
 *  - App\Services\Pos\TableReservationService::cancel
 *
 * Pattern follows tests/Feature/TableReservationFlowTest.php (RefreshDatabase
 * via Pest.php, direct model setup in beforeEach, service + HTTP assertions).
 */

use App\Models\Property;
use App\Models\RestaurantTable;
use App\Models\User;
use App\Services\Pos\TableReservationService;
use Carbon\Carbon;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Resto Update', 'slug' => 'resto-update-'.uniqid(), 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->table = RestaurantTable::create([
        'property_id' => $this->property->id, 'table_number' => 'T-01', 'capacity' => 4, 'is_active' => true,
    ]);
    $this->user = User::create([
        'name' => 'Resto Admin', 'email' => 'resto-'.uniqid().'@x.com', 'password' => bcrypt('password'),
        'property_id' => $this->property->id, 'is_active' => true,
    ]);
    $this->date = now()->addDays(3)->toDateString();
    $this->svc = app(TableReservationService::class);
    $this->actingAs($this->user);
});

function updatePayload($tableId, string $date, string $startTime, int $duration = 60): array
{
    return [
        'restaurant_table_id' => $tableId,
        'guest_name' => 'Budi',
        'party_size' => 2,
        'reservation_date' => $date,
        'start_time' => $startTime,
        'duration_minutes' => $duration,
    ];
}

it('moves a reservation to an empty slot and recalculates end_time via controller update', function () {
    $res = $this->svc->reserve($this->property, [
        'restaurant_table_id' => $this->table->id,
        'guest_name' => 'Budi', 'party_size' => 2,
        'reservation_date' => $this->date, 'start_time' => '19:00',
    ]);

    $this->post(route('panel.pos.tables.update', $res->id), updatePayload($this->table->id, $this->date, '21:00', 60))
        ->assertRedirect();

    $res->refresh();

    expect(Carbon::parse($res->start_time)->format('H:i'))->toBe('21:00')
        ->and(Carbon::parse($res->end_time)->format('H:i'))->toBe('22:00');
});

it('rejects moving a reservation into a conflicting slot via controller update', function () {
    $this->svc->reserve($this->property, [
        'restaurant_table_id' => $this->table->id,
        'guest_name' => 'Ani', 'party_size' => 2,
        'reservation_date' => $this->date, 'start_time' => '19:00',
    ]);
    $resB = $this->svc->reserve($this->property, [
        'restaurant_table_id' => $this->table->id,
        'guest_name' => 'Budi', 'party_size' => 2,
        'reservation_date' => $this->date, 'start_time' => '21:00', 'duration_minutes' => 60,
    ]);

    // 19:30 (+60 mnt) tumpang tindih dengan 19:00-20:30 -> harus ditolak.
    $this->post(route('panel.pos.tables.update', $resB->id), updatePayload($this->table->id, $this->date, '19:30', 60))
        ->assertSessionHasErrors();

    expect(Carbon::parse($resB->fresh()->start_time)->format('H:i'))->toBe('21:00');
});

it('frees the slot after cancel via controller', function () {
    $res = $this->svc->reserve($this->property, [
        'restaurant_table_id' => $this->table->id,
        'guest_name' => 'Budi', 'party_size' => 2,
        'reservation_date' => $this->date, 'start_time' => '19:00',
    ]);

    $this->post(route('panel.pos.tables.cancel', $res->id))->assertRedirect();

    expect($res->fresh()->status)->toBe('cancelled');

    $available = $this->svc->findAvailable($this->property, $this->date, '19:30', 2);

    expect(collect($available)->pluck('id'))->toContain($this->table->id);
});
