<?php

use App\Models\Employee;
use App\Models\HkTask;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\Hk\TaskAutoAssignmentService;

function hkSetup(): array
{
    $property = Property::create(['name' => 'HK', 'slug' => 'hk-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true]);
    $rt = RoomType::create(['property_id' => $property->id, 'code' => 'STD', 'name' => 'STD', 'slug' => 'std-hk', 'base_rate' => 500000, 'max_occupancy' => 2, 'is_active' => true]);
    $room1 = Room::create(['property_id' => $property->id, 'room_type_id' => $rt->id, 'number' => 'H101', 'floor' => 1, 'status' => 'dirty', 'fo_status' => 'checked_out', 'hk_status' => 'dirty']);
    $room2 = Room::create(['property_id' => $property->id, 'room_type_id' => $rt->id, 'number' => 'H201', 'floor' => 2, 'status' => 'dirty', 'fo_status' => 'checked_out', 'hk_status' => 'dirty']);

    $mkAttendant = function (string $name, int $floor) use ($property) {
        static $n = 0;
        $n++;
        $user = User::create(['name' => $name, 'email' => "hk{$n}-" . uniqid() . '@x.com', 'password' => bcrypt('password-password')]);
        Employee::create([
            'property_id' => $property->id, 'user_id' => $user->id, 'employee_no' => 'EMP-' . uniqid(),
            'first_name' => $name, 'position' => 'Room Attendant', 'department' => 'housekeeping',
            'joined_at' => now()->toDateString(), 'basic_salary' => 4000000,
            'is_active' => true, 'default_floor' => $floor,
        ]);

        return $user;
    };

    return [$property, $room1, $room2, $mkAttendant];
}

it('creates checkout cleaning tasks once and marks rooms cleaning', function () {
    [$property] = hkSetup();
    $svc = app(TaskAutoAssignmentService::class);

    expect($svc->createCheckoutTasks($property))->toBe(2);
    expect($svc->createCheckoutTasks($property))->toBe(0); // idempoten
    expect(HkTask::where('property_id', $property->id)->count())->toBe(2);
    expect(HkTask::first()->status)->toBe('pending');
});

it('assigns tasks to linked users preferring same floor and least load', function () {
    [$property, $room1, $room2, $mk] = hkSetup();
    $u1 = $mk('Siti', 1); // lantai 1
    $u2 = $mk('Budi', 2); // lantai 2
    $svc = app(TaskAutoAssignmentService::class);
    $svc->createCheckoutTasks($property);

    $out = $svc->autoAssign($property);
    expect($out['assigned'])->toBe(2);

    $t1 = HkTask::where('room_id', $room1->id)->first();
    $t2 = HkTask::where('room_id', $room2->id)->first();
    // assignee_id wajib user id yang valid (FK users), bukan employee id
    expect($t1->assignee_id)->toBe($u1->id);
    expect($t2->assignee_id)->toBe($u2->id);
    expect(User::whereIn('id', [$t1->assignee_id, $t2->assignee_id])->count())->toBe(2);

    // jalan kedua: tidak ada pending tersisa
    expect($svc->autoAssign($property)['assigned'])->toBe(0);

    $summary = $svc->getWorkloadSummary($property);
    expect($summary)->toHaveCount(2);
});
