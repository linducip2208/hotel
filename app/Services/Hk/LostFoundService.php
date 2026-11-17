<?php

namespace App\Services\Hk;

use App\Models\LostFoundItem;
use Illuminate\Pagination\LengthAwarePaginator;

class LostFoundService
{
    public function list(int $propertyId, array $filters = []): LengthAwarePaginator
    {
        return LostFoundItem::where('property_id', $propertyId)
            ->with(['room', 'foundByUser', 'claimedByGuest'])
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($filters['category'] ?? null, fn ($q, $c) => $q->where('category', $c))
            ->when($filters['search'] ?? null, fn ($q, $t) => $q->where(function ($qq) use ($t) {
                $qq->where('name', 'like', "%{$t}%")
                    ->orWhere('item_number', 'like', "%{$t}%")
                    ->orWhere('location_found', 'like', "%{$t}%");
            }))
            ->when($filters['date_from'] ?? null, fn ($q, $d) => $q->whereDate('found_at', '>=', $d))
            ->when($filters['date_to'] ?? null, fn ($q, $d) => $q->whereDate('found_at', '<=', $d))
            ->orderByDesc('found_at')
            ->paginate(25);
    }

    public function statusCounts(int $propertyId): array
    {
        return LostFoundItem::where('property_id', $propertyId)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();
    }

    public function store(int $propertyId, array $data, int $userId): LostFoundItem
    {
        $data['property_id'] = $propertyId;
        $data['found_by_user_id'] = $userId;
        $data['item_number'] = LostFoundItem::generateItemNumber();
        // HH-FIX: status eksplisit (DB default tidak tercermin di model baru).
        $data['status'] = $data['status'] ?? 'found';

        if (! empty($data['photos_upload'])) {
            $paths = [];
            foreach ($data['photos_upload'] as $file) {
                $paths[] = $this->storePhoto($file);
            }
            $data['photos'] = $paths;
        }
        unset($data['photos_upload']);

        return LostFoundItem::create($data);
    }

    public function update(int $id, int $propertyId, array $data): LostFoundItem
    {
        $item = LostFoundItem::where('property_id', $propertyId)->findOrFail($id);

        if (! empty($data['photos_upload'])) {
            $paths = $data['photos'] ?? [];
            foreach ($data['photos_upload'] as $file) {
                $paths[] = $this->storePhoto($file);
            }
            $data['photos'] = $paths;
        }
        unset($data['photos_upload']);

        $item->update($data);

        return $item;
    }

    public function claim(int $id, int $propertyId, array $data): LostFoundItem
    {
        $item = LostFoundItem::where('property_id', $propertyId)->findOrFail($id);
        $item->update([
            'status' => 'claimed',
            'claimed_at' => now(),
            'claimed_by_guest_id' => $data['claimed_by_guest_id'] ?? null,
            'claim_verified_by' => $data['claim_verified_by'] ?? null,
        ]);

        return $item;
    }

    public function dispose(int $id, int $propertyId): LostFoundItem
    {
        $item = LostFoundItem::where('property_id', $propertyId)->findOrFail($id);
        $item->update(['status' => 'disposed']);

        return $item;
    }

    public function donate(int $id, int $propertyId): LostFoundItem
    {
        $item = LostFoundItem::where('property_id', $propertyId)->findOrFail($id);
        $item->update(['status' => 'donated']);

        return $item;
    }

    public function returnToOwner(int $id, int $propertyId): LostFoundItem
    {
        $item = LostFoundItem::where('property_id', $propertyId)->findOrFail($id);
        $item->update([
            'status' => 'returned',
            'claimed_at' => now(),
        ]);

        return $item;
    }

    public function find(int $id, int $propertyId): LostFoundItem
    {
        return LostFoundItem::where('property_id', $propertyId)
            ->with(['room', 'foundByUser', 'claimedByGuest'])
            ->findOrFail($id);
    }

    /**
     * Store a photo to the private disk after verifying its real MIME type.
     */
    private function storePhoto(mixed $file): string
    {
        $real = $file instanceof \Illuminate\Http\UploadedFile
            ? $file->getMimeType()
            : null;

        if (! in_array($real, ['image/jpeg', 'image/png'], true)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'photos_upload' => 'Foto harus JPEG atau PNG asli.',
            ]);
        }

        // SECURITY: private disk — item photos must never be web-accessible.
        return $file->store('lost-found', 'local');
    }

    public function getExpiringItems(int $propertyId, int $days = 7): array
    {
        // HH-FIX: tanpa DATE_ADD khusus-MySQL — hitung di PHP agar jalan di
        // sqlite/Postgres/MySQL.
        $threshold = now()->addDays($days);

        return LostFoundItem::where('property_id', $propertyId)
            ->where('status', 'found')
            ->orderBy('found_at')
            ->get()
            ->filter(fn ($item) => $item->found_at
                && $item->found_at->copy()->addDays((int) ($item->disposal_days ?? 30)) <= $threshold)
            ->values()
            ->toArray();
    }
}
