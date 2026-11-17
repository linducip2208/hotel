<?php

use App\Models\EFakturRecord;
use App\Models\Folio;
use App\Models\FolioCharge;
use App\Models\Property;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $this->property = Property::create([
        'name' => 'NSFP Hotel', 'slug' => 'nsfp-hotel', 'region_code' => 'ID-JK',
        'total_rooms' => 5, 'is_active' => true,
        'npwp' => '01.234.567.8-901.000', 'legal_name' => 'PT NSFP Hotel',
    ]);
    $this->user = User::create([
        'name' => 'NSFP Admin', 'email' => 'nsfp-admin@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->property->id,
    ]);
    $this->user->assignRole('super_owner');
    $this->actingAs($this->user);
});

it('generates 10 NSFP with unique 13-digit numbers marked available', function () {
    $this->post(route('panel.accounting.coretax.nsfp-generate'), ['count' => 10])
        ->assertRedirect();

    $numbers = EFakturRecord::where('property_id', $this->property->id)->pluck('nomor_faktur');

    expect($numbers)->toHaveCount(10)
        ->and($numbers->unique()->values()->all())->toHaveCount(10);

    foreach ($numbers as $nsfp) {
        expect($nsfp)->toMatch('/^\d{13}$/');
    }

    expect(
        EFakturRecord::where('property_id', $this->property->id)
            ->where('status', '!=', 'available')
            ->count()
    )->toBe(0);
});

it('generating again appends new numbers without duplicating existing ones', function () {
    $this->post(route('panel.accounting.coretax.nsfp-generate'), ['count' => 10])
        ->assertRedirect();

    $first = EFakturRecord::where('property_id', $this->property->id)
        ->pluck('nomor_faktur')->sort()->values()->all();

    $this->post(route('panel.accounting.coretax.nsfp-generate'), ['count' => 10])
        ->assertRedirect();

    $all = EFakturRecord::where('property_id', $this->property->id)
        ->pluck('nomor_faktur')->sort()->values()->all();

    expect($all)->toHaveCount(20)
        ->and($all)->toEqual(array_values(array_unique($all)));
});

it('records e-faktur XML download for a stored record', function () {
    $folio = Folio::create([
        'property_id' => $this->property->id, 'folio_no' => 'F-NSFP-1', 'status' => 'open',
    ]);
    FolioCharge::create([
        'folio_id' => $folio->id, 'property_id' => $this->property->id,
        'charge_date' => now()->toDateString(), 'description' => 'Room 1 night',
        'category' => 'room', 'qty' => 1, 'amount' => 1110000, 'tax_amount' => 111000,
    ]);

    $out = app(\App\Services\Coretax\EfakturXmlGenerator::class)
        ->generateForFolio($folio, '0002614000099');

    expect($out['success'])->toBeTrue();

    $record = EFakturRecord::where('nomor_faktur', '0002614000099')->firstOrFail();

    $response = $this->get(route('panel.accounting.coretax.download', $record->id));
    $response->assertOk();
    expect($response->headers->get('Content-Type'))->toContain('xml');

    $body = $response->getContent();
    expect($body)->toContain('<NomorFaktur>0002614000099</NomorFaktur>')
        ->and(@simplexml_load_string($body))->not->toBeFalse();
});
