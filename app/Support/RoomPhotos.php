<?php

namespace App\Support;

use App\Models\Room;
use App\Models\RoomType;

/**
 * Memberikan URL foto deterministic per Room.
 *
 * Strategi (dengan urutan fallback):
 *   1. Pool lokal per kode type (SUP/DLX/STE) — foto hotel dari data lama
 *      yang sudah disimpan di public/images/hotel, tanpa ketergantungan internet.
 *      Tiap kamar dapat foto berbeda berdasarkan index dalam pool.
 *   2. Foto dari kolom photos[] di RoomType (legacy fallback).
 *   3. Foto exterior lokal — dijamin selalu ada.
 *
 * Kenapa: setiap dari 100+ kamar harus punya foto walau type cuma punya 4 entry.
 */
class RoomPhotos
{
    /** Pool foto lokal per kode type (path relatif public). */
    private const POOLS = [
        'SUP' => [
            '/images/hotel/superior-1.jpg',
            '/images/hotel/superior-2.jpg',
            '/images/hotel/superior-3.jpg',
            '/images/hotel/superior-4.jpg',
        ],
        'DLX' => [
            '/images/hotel/deluxe-1.jpg',
            '/images/hotel/deluxe-2.jpg',
            '/images/hotel/deluxe-3.jpg',
            '/images/hotel/deluxe-4.jpg',
        ],
        'STE' => [
            '/images/hotel/suite-1.jpg',
            '/images/hotel/suite-2.jpg',
            '/images/hotel/suite-3.jpg',
            '/images/hotel/suite-4.jpg',
        ],
    ];

    /** Foto exterior lokal (hero & fallback terakhir, selalu ada). */
    public const HERO = '/images/hotel/hero.jpg';

    public const POOL = '/images/hotel/pool.jpg';

    /**
     * Foto deterministic untuk satu Room.
     *
     * @param  Room|object  $room  perlu punya id, room_type_id (atau ->roomType->code)
     */
    public static function forRoom($room): string
    {
        $code = self::resolveTypeCode($room);
        $pool = self::POOLS[$code] ?? null;

        if ($pool) {
            $index = ((int) $room->id - 1) % count($pool);

            return $pool[$index];
        }

        // Fallback: foto dari kolom photos[] di RoomType
        if (isset($room->roomType) && $room->roomType) {
            $photos = $room->roomType->photos;
            if (is_string($photos)) {
                $photos = json_decode($photos, true);
            }
            if (is_array($photos) && count($photos) > 0) {
                $index = ((int) $room->id - 1) % count($photos);

                return $photos[array_keys($photos)[$index]] ?? $photos[0];
            }
        }

        // Last resort: exterior lokal — dijamin selalu ada
        return self::POOL;
    }

    /**
     * Foto untuk satu RoomType (cover image, untuk listing tipe kamar).
     */
    public static function forRoomType(RoomType $rt, int $index = 0): string
    {
        $code = $rt->code ?? '';
        $pool = self::POOLS[$code] ?? null;

        if ($pool) {
            return $pool[$index % count($pool)];
        }

        // Fallback ke kolom photos[]
        $photos = $rt->photos;
        if (is_string($photos)) {
            $photos = json_decode($photos, true);
        }
        if (is_array($photos) && count($photos) > 0) {
            return $photos[$index % count($photos)] ?? $photos[0];
        }

        return self::HERO;
    }

    private static function resolveTypeCode($room): string
    {
        if (isset($room->roomType) && $room->roomType?->code) {
            return $room->roomType->code;
        }
        if (isset($room->room_type_code)) {
            return (string) $room->room_type_code;
        }
        // Fallback: lookup
        if (! empty($room->room_type_id)) {
            $rt = RoomType::find($room->room_type_id);

            return $rt?->code ?? '';
        }

        return '';
    }
}
