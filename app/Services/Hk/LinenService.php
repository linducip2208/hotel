<?php

namespace App\Services\Hk;

use App\Models\LaundryTransaction;
use App\Models\LinenCategory;
use App\Models\UniformAssignment;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LinenService
{
    public function getStockLevels(int $propertyId): Collection
    {
        return LinenCategory::where('property_id', $propertyId)
            ->withCount('transactions')
            ->orderBy('type')
            ->orderBy('name')
            ->get();
    }

    public function recordTransaction(array $data): LaundryTransaction
    {
        return DB::transaction(function () use ($data) {
            $category = LinenCategory::findOrFail($data['linen_category_id']);
            $quantity = (int) $data['quantity'];

            switch ($data['transaction_type']) {
                case 'issue':
                    if ($category->current_stock < $quantity) {
                        throw new \RuntimeException('Stok tidak mencukupi. Tersedia: '.$category->current_stock);
                    }
                    $category->decrement('current_stock', $quantity);
                    break;
                case 'return':
                    $category->increment('current_stock', $quantity);
                    break;
                case 'wash':
                    break;
                case 'discard':
                    if ($category->current_stock < $quantity) {
                        throw new \RuntimeException('Stok tidak mencukupi untuk discard.');
                    }
                    $category->decrement('current_stock', $quantity);
                    $category->increment('damaged_count', $quantity);
                    break;
                case 'audit':
                    $category->update(['current_stock' => $quantity]);
                    break;
            }

            $category->save();

            return LaundryTransaction::create([
                'property_id' => $category->property_id,
                'linen_category_id' => $category->id,
                'room_id' => $data['room_id'] ?? null,
                'transaction_type' => $data['transaction_type'],
                'quantity' => $quantity,
                'location_from' => $data['location_from'] ?? null,
                'location_to' => $data['location_to'] ?? null,
                'performed_by_user_id' => auth()->id(),
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    public function getRoomUsage(int $propertyId, int $roomId): Collection
    {
        return LaundryTransaction::where('property_id', $propertyId)
            ->where('room_id', $roomId)
            ->with('linenCategory')
            ->latest()
            ->limit(50)
            ->get();
    }

    public function getParAlerts(int $propertyId): Collection
    {
        return LinenCategory::where('property_id', $propertyId)
            ->where('par_level', '>', 0)
            ->get()
            ->filter(fn ($c) => $c->current_stock < $c->par_level);
    }

    public function getRecentTransactions(int $propertyId, int $limit = 20): Collection
    {
        return LaundryTransaction::where('property_id', $propertyId)
            ->with(['linenCategory', 'performedBy'])
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function assignUniform(array $data): UniformAssignment
    {
        return DB::transaction(function () use ($data) {
            $category = LinenCategory::where('id', $data['linen_category_id'])
                ->where('property_id', $data['property_id'])
                ->firstOrFail();
            $qty = max(1, (int) ($data['quantity_assigned'] ?? 1));
            if ($category->current_stock < $qty) {
                throw new \RuntimeException('Stok linen tidak mencukupi. Tersedia: '.$category->current_stock);
            }
            $category->decrement('current_stock', $qty);
            LaundryTransaction::create([
                'property_id' => $category->property_id,
                'linen_category_id' => $category->id,
                'room_id' => null,
                'transaction_type' => 'issue',
                'quantity' => $qty,
                'performed_by_user_id' => auth()->id(),
                'notes' => 'Uniform assign employee #'.($data['employee_id'] ?? '-'),
            ]);

            return UniformAssignment::create([
                'property_id' => $data['property_id'],
                'employee_id' => $data['employee_id'],
                'linen_category_id' => $data['linen_category_id'],
                'quantity_assigned' => $qty,
                'assigned_date' => $data['assigned_date'] ?? today()->toDateString(),
                'condition' => $data['condition'] ?? 'baik',
            ]);
        });
    }

    public function returnUniform(int $assignmentId, ?string $condition = null, ?int $propertyId = null): UniformAssignment
    {
        // HH-FIX: parameter eksplisit (tidak baca request global), scope properti,
        // tolak pengembalian ganda, stok dikembalikan.
        return DB::transaction(function () use ($assignmentId, $condition, $propertyId) {
            $q = UniformAssignment::where('id', $assignmentId);
            if ($propertyId) {
                $q->where('property_id', $propertyId);
            }
            $assignment = $q->firstOrFail();
            if ($assignment->returned_date) {
                throw new \RuntimeException('Seragam ini sudah dikembalikan sebelumnya.');
            }
            $assignment->update([
                'returned_date' => today()->toDateString(),
                'condition' => $condition ?? $assignment->condition,
            ]);
            LinenCategory::where('id', $assignment->linen_category_id)
                ->increment('current_stock', (int) $assignment->quantity_assigned);
            LaundryTransaction::create([
                'property_id' => $assignment->property_id,
                'linen_category_id' => $assignment->linen_category_id,
                'room_id' => null,
                'transaction_type' => 'return',
                'quantity' => (int) $assignment->quantity_assigned,
                'performed_by_user_id' => auth()->id(),
                'notes' => 'Uniform return assignment #'.$assignment->id,
            ]);

            return $assignment->fresh();
        });
    }

    public function getUniforms(int $propertyId): Collection
    {
        return UniformAssignment::where('property_id', $propertyId)
            ->with(['employee', 'linenCategory'])
            ->latest('assigned_date')
            ->get();
    }
}
