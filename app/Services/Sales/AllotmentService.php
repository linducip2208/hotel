<?php

namespace App\Services\Sales;

use App\Models\Allotment;
use InvalidArgumentException;
use OverflowException;

class AllotmentService
{
    public function pickup(Allotment $allotment, int $rooms): Allotment
    {
        if ($rooms < 1) {
            throw new InvalidArgumentException('Pickup quantity must be at least 1.');
        }

        if ($rooms > $allotment->remaining) {
            throw new OverflowException('Pickup exceeds remaining allotment.');
        }

        $allotment->increment('rooms_picked_up', $rooms);

        return $allotment->refresh();
    }

    public function release(Allotment $allotment): Allotment
    {
        $allotment->update(['status' => 'released']);

        return $allotment->refresh();
    }
}
