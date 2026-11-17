<?php

namespace App\Services\Hk;

use App\Models\Employee;
use App\Models\HkTask;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\Room;

class TaskAutoAssignmentService
{
    public function createCheckoutTasks(Property $property): int
    {
        $checkedOutRooms = Room::where('property_id', $property->id)
            ->where('fo_status', 'checked_out')
            ->where('hk_status', '!=', 'cleaning')
            ->get();

        $count = 0;
        foreach ($checkedOutRooms as $room) {
            $exists = HkTask::where('property_id', $property->id)
                ->where('room_id', $room->id)
                ->whereDate('scheduled_date', now()->toDateString())
                ->whereIn('status', ['pending', 'in_progress'])
                ->exists();
            if ($exists) {
                continue;
            }

            HkTask::create([
                'property_id' => $property->id,
                'room_id' => $room->id,
                'type' => 'cleaning',
                'priority' => $this->determinePriority($room),
                'status' => 'pending',
                'scheduled_date' => now()->toDateString(),
                'duration' => 30,
                'notes' => 'Auto-generated: checkout cleaning',
            ]);

            $room->update(['hk_status' => 'cleaning']);
            $count++;
        }

        return $count;
    }

    protected function determinePriority(Room $room): string
    {
        if ($room->is_vip ?? false) {
            return 'high';
        }

        $tomorrowArrival = Reservation::whereHas('rooms', function ($q) use ($room) {
            $q->where('room_id', $room->id);
        })->whereDate('check_in', now()->addDay()->toDateString())->exists();

        if ($tomorrowArrival) {
            return 'high';
        }

        return 'medium';
    }

    public function autoAssign(Property $property): array
    {
        $tasks = HkTask::where('property_id', $property->id)
            ->where('status', 'pending')
            ->whereDate('scheduled_date', now()->toDateString())
            ->whereNull('assignee_id')
            ->with('room')
            ->orderBy('priority', 'desc')
            ->get();

        $attendants = Employee::where('property_id', $property->id)
            ->where('department', 'housekeeping')
            ->where('is_active', true)
            ->whereNotNull('user_id')
            ->get();

        if ($tasks->isEmpty() || $attendants->isEmpty()) {
            return ['assigned' => 0, 'total' => $tasks->count()];
        }

        // HH-FIX: hk_tasks.assignee_id FK ke users — simpan user_id karyawan,
        // bukan employee id (sebelumnya menunjuk user yang salah / FK violation).
        $workload = [];
        foreach ($attendants as $attendant) {
            $workload[$attendant->user_id] = HkTask::where('assignee_id', $attendant->user_id)
                ->whereIn('status', ['pending', 'in_progress', 'assigned'])
                ->count();
        }

        $assigned = 0;
        foreach ($tasks as $task) {
            $taskFloor = $task->room->floor ?? 0;

            $bestUserId = null;
            $bestScore = PHP_INT_MAX;

            foreach ($attendants as $attendant) {
                $uid = $attendant->user_id;
                $attendantFloor = $attendant->default_floor ?? 0;
                $floorBonus = ($taskFloor === $attendantFloor) ? -2 : 0;
                $score = $workload[$uid] + $floorBonus;

                if ($score < $bestScore) {
                    $bestScore = $score;
                    $bestUserId = $uid;
                }
            }

            if ($bestUserId) {
                $task->update(['assignee_id' => $bestUserId, 'status' => 'assigned']);
                $workload[$bestUserId]++;
                $assigned++;
            }
        }

        return ['assigned' => $assigned, 'total' => $tasks->count()];
    }

    public function getWorkloadSummary(Property $property): array
    {
        $attendants = Employee::where('property_id', $property->id)
            ->where('department', 'housekeeping')
            ->where('is_active', true)
            ->get();

        $summary = [];
        foreach ($attendants as $attendant) {
            // HH-FIX: assignee_id menyimpan user_id (lihat autoAssign).
            $uid = $attendant->user_id;
            $pending = $uid ? HkTask::where('assignee_id', $uid)
                ->whereIn('status', ['pending', 'assigned'])->count() : 0;
            $inProgress = $uid ? HkTask::where('assignee_id', $uid)
                ->where('status', 'in_progress')->count() : 0;
            $completed = $uid ? HkTask::where('assignee_id', $uid)
                ->where('status', 'done')
                ->whereDate('updated_at', now()->toDateString())->count() : 0;
            $summary[] = [
                'id' => $attendant->id,
                'name' => $attendant->full_name,
                'pending' => $pending,
                'in_progress' => $inProgress,
                'completed' => $completed,
                'total' => $pending + $inProgress,
            ];
        }

        return $summary;
    }
}
