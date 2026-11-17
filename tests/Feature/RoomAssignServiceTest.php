<?php

use App\Models\Property;
use App\Models\RatePlan;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\Fo\ReservationService;
use App\Services\Fo\ReservationValidationException;
use App\Services\Fo\RoomAssignmentService;
use Database\Seeders\RolesAndPermissionsSeeder;

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    $this->property = Property::create([
        'name' => 'Reassign Hotel', 'slug' => 'reassign-hotel', 'region_code' => 'ID-JK',
        'total_rooms' => 3, 'is_active' => true,
    ]);
    $this->stdType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'std-reassign',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->dlxType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'DLX', 'name' => 'Deluxe', 'slug' => 'dlx-reassign',
        'max_occupancy' => 2, 'base_rate' => 800000, 'is_active' => true,
    ]);
    $this->plan = RatePlan::create([
        'property_id' => $this->property->id, 'code' => 'BAR', 'name' => 'BAR', 'is_active' => true,
    ]);

    $this->room101 = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->stdType->id,
        'number' => '101', 'floor' => 1, 'hk_status' => 'clean', 'fo_status' => 'vacant', 'is_active' => true,
    ]);
    $this->room102 = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->stdType->id,
        'number' => '102', 'floor' => 1, 'hk_status' => 'clean', 'fo_status' => 'vacant', 'is_active' => true,
    ]);
    $this->room201 = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->dlxType->id,
        'number' => '201', 'floor' => 2, 'hk_status' => 'clean', 'fo_status' => 'vacant', 'is_active' => true,
    ]);

    $this->user = User::create([
        'name' => 'Reassign Admin', 'email' => 'reassign-admin@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->property->id,
    ]);
    $this->user->assignRole('super_owner');
    $this->actingAs($this->user);

    $this->svc = app(ReservationService::class);
    $this->assignSvc = app(RoomAssignmentService::class);
    config(['hotel.auto_assign_room' => false]);
});

function reassignUnassignedReservation($svc, $property, $roomType, $plan): Reservation
{
    return $svc->create([
        'property_id' => $property->id,
        'check_in' => now()->toDateString(),
        'check_out' => now()->addDay()->toDateString(),
        'rooms' => [['room_type_id' => $roomType->id, 'rate_plan_id' => $plan->id, 'adults' => 1]],
        'primary_guest' => ['first_name' => 'Reassign', 'email' => 'reassign-'.uniqid().'@x.com'],
    ]);
}

function reassignOccupy($rr, $room): void
{
    $rr->update(['room_id' => $room->id]);
    $room->update(['fo_status' => 'reserved']);
}

it('menolak reassign ke kamar beda tipe', function () {
    $reservation = reassignUnassignedReservation($this->svc, $this->property, $this->stdType, $this->plan);
    $rr = $reservation->rooms->first();
    reassignOccupy($rr, $this->room101);

    expect(fn () => $this->assignSvc->reassign(
        $reservation->fresh(), $rr->id, $this->room201->id
    ))->toThrow(ReservationValidationException::class, 'Tipe kamar tidak sesuai');

    expect((int) $rr->fresh()->room_id)->toBe($this->room101->id);
});

it('menolak reassign ke kamar yang overlap terisi', function () {
    $first = reassignUnassignedReservation($this->svc, $this->property, $this->stdType, $this->plan);
    reassignOccupy($first->rooms->first(), $this->room101);

    $second = reassignUnassignedReservation($this->svc, $this->property, $this->stdType, $this->plan);
    $secondRr = $second->rooms->first();
    reassignOccupy($secondRr, $this->room102);

    expect(fn () => $this->assignSvc->reassign(
        $second->fresh(), $secondRr->id, $this->room101->id
    ))->toThrow(ReservationValidationException::class, 'sudah ditempati');

    expect((int) $secondRr->fresh()->room_id)->toBe($this->room102->id);
});

it('getAvailableOptions mengecualikan kamar yang sudah ditempati di rentang itu', function () {
    $first = reassignUnassignedReservation($this->svc, $this->property, $this->stdType, $this->plan);
    reassignOccupy($first->rooms->first(), $this->room101);

    $third = reassignUnassignedReservation($this->svc, $this->property, $this->stdType, $this->plan);

    $options = $this->assignSvc->getAvailableOptions($third->fresh());
    $numbers = $options->pluck('number')->all();

    expect($numbers)->not->toContain('101');
    expect($numbers)->toContain('102');
});
