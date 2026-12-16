<?php

use App\Models\Property;
use App\Models\User;

/**
 * Kontrak dasar API v1: endpoint operasional wajib menolak request tanpa
 * token Sanctum dengan 401 JSON (bukan redirect HTML) dan mengembalikan
 * body error yang konsisten.
 */
it('menolak request tanpa autentikasi dengan 401 JSON pada endpoint inti', function () {
    $endpoints = [
        '/api/v1/properties',
        '/api/v1/room-types',
        '/api/v1/availability',
        '/api/v1/rates',
        '/api/v1/reservations',
        '/api/v1/guests',
        '/api/v1/hk/rooms',
    ];

    foreach ($endpoints as $uri) {
        $response = $this->getJson($uri);

        $response->assertStatus(401)
            ->assertHeader('content-type', 'application/json')
            ->assertJsonPath('message', 'Unauthenticated.');
    }
});

it('mengembalikan 404 JSON untuk resource API yang tidak ada saat terautentikasi', function () {
    $property = Property::create([
        'name' => 'API Contract Hotel', 'slug' => 'api-contract-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $user = User::create([
        'name' => 'API Contract User', 'email' => 'api-contract@example.test',
        'password' => bcrypt('password-password'), 'property_id' => $property->id,
    ]);

    $this->actingAs($user, 'sanctum')
        ->getJson('/api/v1/reservations/999999')
        ->assertNotFound()
        ->assertHeader('content-type', 'application/json');
});
