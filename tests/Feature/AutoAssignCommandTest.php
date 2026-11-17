<?php

use App\Models\Employee;
use App\Models\HkTask;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'AutoAssign Cmd Hotel', 'slug' => 'autoassign-cmd-'.uniqid(),
        'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $rt = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'STD',
        'slug' => 'std-cmd-'.uniqid(), 'base_rate' => 500000, 'max_occupancy' => 2, 'is_active' => true,
    ]);
    $mkRoom = fn (string $number, int $floor) => Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $rt->id,
        'number' => $number.'-'.uniqid(), 'floor' => $floor,
        'status' => 'dirty', 'fo_status' => 'checked_out', 'hk_status' => 'dirty',
    ]);
    $this->room1 = $mkRoom('C101', 1);
    $this->room2 = $mkRoom('C201', 2);

    $n = 0;
    $mkAttendant = function (string $name, int $floor) use (&$n) {
        $n++;
        $user = User::create([
            'name' => $name, 'email' => "cmd-hk{$n}-".uniqid().'@x.com',
            'password' => bcrypt('password-password'),
        ]);
        Employee::create([
            'property_id' => $this->property->id, 'user_id' => $user->id,
            'employee_no' => 'EMP-'.uniqid(), 'first_name' => $name,
            'position' => 'Room Attendant', 'department' => 'housekeeping',
            'joined_at' => now()->toDateString(), 'basic_salary' => 4000000,
            'is_active' => true, 'default_floor' => $floor,
        ]);

        return $user;
    };
    $this->u1 = $mkAttendant('Siti', 1);
    $this->u2 = $mkAttendant('Budi', 2);
});

it('creates checkout tasks and assigns them to HK via artisan command', function () {
    $this->artisan('hk:auto-assign')->assertSuccessful();

    $tasks = HkTask::where('property_id', $this->property->id)->get();
    expect($tasks)->toHaveCount(2);

    foreach ($tasks as $task) {
        expect($task->status)->toBe('assigned');
        expect($task->assignee_id)->not->toBeNull();
    }
    expect(User::whereIn('id', $tasks->pluck('assignee_id'))->count())->toBe(2);
});

it('is idempotent on second run without duplicates', function () {
    $this->artisan('hk:auto-assign')->assertSuccessful();
    $this->artisan('hk:auto-assign')->assertSuccessful();

    expect(HkTask::where('property_id', $this->property->id)->count())->toBe(2);
});
