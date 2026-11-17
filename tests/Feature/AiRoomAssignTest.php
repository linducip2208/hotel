<?php

use App\Models\Inventory;
use App\Models\Property;
use App\Models\Rate;
use App\Models\RatePlan;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\Fo\ReservationService;
use App\Services\Fo\RoomAssignmentAiService;
use App\Services\Fo\RoomAssignmentService;
use Database\Seeders\RolesAndPermissionsSeeder;

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    $this->property = Property::create([
        'name' => 'AI Assign Hotel', 'slug' => 'ai-assign-hotel', 'region_code' => 'ID-JK',
        'total_rooms' => 4, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'std-ai-assign',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->plan = RatePlan::create([
        'property_id' => $this->property->id, 'code' => 'BAR', 'name' => 'BAR', 'is_active' => true,
    ]);

    // Rates + inventory ala ReservationOversellTest (cukup untuk 4 malam, stok longgar).
    foreach (range(0, 3) as $d) {
        $date = now()->addDays($d)->toDateString();
        Rate::create([
            'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
            'rate_plan_id' => $this->plan->id, 'date' => $date, 'amount' => 500000, 'currency' => 'IDR',
        ]);
        Inventory::create([
            'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
            'date' => $date, 'total' => 10,
        ]);
    }

    $this->room101 = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'number' => '101', 'floor' => 1, 'view' => 'city',
        'hk_status' => 'clean', 'fo_status' => 'vacant', 'is_active' => true,
    ]);
    $this->room102Dirty = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'number' => '102', 'floor' => 1, 'view' => 'city',
        'hk_status' => 'dirty', 'fo_status' => 'vacant', 'is_active' => true,
    ]);
    $this->room103Ooo = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'number' => '103', 'floor' => 1, 'view' => 'city',
        'hk_status' => 'clean', 'fo_status' => 'out_of_order', 'is_active' => true,
    ]);
    $this->room201 = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'number' => '201', 'floor' => 2, 'view' => 'sea',
        'hk_status' => 'clean', 'fo_status' => 'vacant', 'is_active' => true,
    ]);

    $this->user = User::create([
        'name' => 'AI Assign Admin', 'email' => 'ai-assign-admin@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->property->id,
    ]);
    $this->user->assignRole('super_owner');
    $this->actingAs($this->user);

    $this->svc = app(ReservationService::class);

    // Mati saat pembuatan reservasi (agar row reservation_rooms belum terisi,
    // ReservationService::create ikut auto-assign bila flag ini true),
    // dinyalakan lagi di tiap test yang memanggil assign() eksplisit.
    config(['hotel.auto_assign_room' => false]);
    config(['hotel.room_assignment_rules' => [
        'guest_preference' => true,
        'floor_balance' => false,
        'room_proximity' => false,
        'previous_room' => false,
        'clean_first' => true,
        'first_available' => true,
    ]]);
});

function aiUnassignedReservation($svc, $property, $roomType, $plan): Reservation
{
    return $svc->create([
        'property_id' => $property->id,
        'check_in' => now()->toDateString(),
        'check_out' => now()->addDay()->toDateString(),
        'rooms' => [['room_type_id' => $roomType->id, 'rate_plan_id' => $plan->id, 'adults' => 1]],
        'primary_guest' => ['first_name' => 'Ai', 'email' => 'ai-'.uniqid().'@x.com'],
    ]);
}

it('auto-assign memilih kamar kosong yang sesuai preferensi lantai dan view', function () {
    $reservation = aiUnassignedReservation($this->svc, $this->property, $this->roomType, $this->plan);

    config(['hotel.auto_assign_room' => true]);
    $assigned = app(RoomAssignmentService::class)->assign(
        $reservation->fresh(),
        ['preferred_floor' => 2, 'preferred_view' => 'sea']
    );

    expect($assigned)->not->toBeNull();
    expect($assigned->number)->toBe('201');
    expect((int) $reservation->rooms->first()->fresh()->room_id)->toBe($assigned->id);
    // Future arrival → reserved, bukan occupied.
    expect($assigned->fresh()->fo_status)->toBe('reserved');
});

it('AI service menilai view cocok tertinggi dan kamar OOO tidak pernah jadi kandidat', function () {
    $reservation = aiUnassignedReservation($this->svc, $this->property, $this->roomType, $this->plan);
    $guest = $reservation->primaryGuest;
    $guest->update(['preferences' => ['preferred_view' => 'sea']]);
    $guest->profile()->firstOrCreate([], ['preferred_floor' => '2']);

    $ai = app(RoomAssignmentAiService::class);
    $rr = $reservation->rooms->first();

    $best = $ai->assignOptimal($rr);
    expect($best)->not->toBeNull();
    expect($best->number)->toBe('201');

    // Skor: view cocok + bersih > kotor; kamar dirty selalu kalah dari clean se-tipe.
    expect($ai->getAssignmentScore($this->room201, $rr))
        ->toBeGreaterThan($ai->getAssignmentScore($this->room101, $rr));
    expect($ai->getAssignmentScore($this->room101, $rr))
        ->toBeGreaterThan($ai->getAssignmentScore($this->room102Dirty, $rr));

    // OOO dikecualikan dari kandidat tersedia.
    $available = app(RoomAssignmentService::class)->getAvailableRooms(
        $this->property->id, $this->roomType->id, now(), now()->addDay()
    );
    expect($available->pluck('number'))->not->toContain('103');
});

it('kamar dirty dilewati saat ada kamar clean kosong', function () {
    $reservation = aiUnassignedReservation($this->svc, $this->property, $this->roomType, $this->plan);

    config(['hotel.auto_assign_room' => true]);
    $assigned = app(RoomAssignmentService::class)->assign($reservation->fresh());

    expect($assigned)->not->toBeNull();
    expect($assigned->number)->toBe('101'); // clean bernomor terkecil, bukan 102 (dirty) / 103 (OOO)
    expect($assigned->hk_status)->toBe('clean');
});

it('swap antar reservasi valid menukar kamar', function () {
    $r1 = aiUnassignedReservation($this->svc, $this->property, $this->roomType, $this->plan);
    $r2 = aiUnassignedReservation($this->svc, $this->property, $this->roomType, $this->plan);

    $this->post(route('panel.fo.room-assignment.assign'), [
        'reservation_room_id' => $r1->rooms->first()->id, 'room_id' => $this->room101->id,
    ])->assertSessionHasNoErrors();
    $this->post(route('panel.fo.room-assignment.assign'), [
        'reservation_room_id' => $r2->rooms->first()->id, 'room_id' => $this->room201->id,
    ])->assertSessionHasNoErrors();

    $this->post(route('panel.fo.room-assignment.swap'), [
        'reservation_room_a' => $r1->rooms->first()->id,
        'reservation_room_b' => $r2->rooms->first()->id,
    ])->assertSessionHasNoErrors();

    expect((int) $r1->rooms->first()->fresh()->room_id)->toBe($this->room201->id);
    expect((int) $r2->rooms->first()->fresh()->room_id)->toBe($this->room101->id);
});
