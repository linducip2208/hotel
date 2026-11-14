<?php

use App\Models\Folio;
use App\Models\FolioCharge;
use App\Models\Property;
use App\Services\Coretax\EfakturXmlGenerator;
use Illuminate\Support\Facades\Cache;

function fxSeedCache(): void
{
    Cache::put('fx_rates_IDR', ['USD' => 0.0000625, 'SGD' => 0.000085, 'EUR' => 0.000058, 'IDR' => 1], 3600);
}

it('converts IDR to USD from cached rates without network', function () {
    fxSeedCache();
    $svc = app(\App\Services\Finance\FxRateService::class);
    expect($svc->convert(1000000, 'IDR', 'USD'))->toBe(62.5);
    expect($svc->convert(1000000, 'IDR', 'XXX'))->toBe(1000000.0); // unknown → 1:1
});

it('builds a supported-currency rate card', function () {
    fxSeedCache();
    $card = app(\App\Services\Finance\FxRateService::class)->getRateCard('IDR');
    $codes = collect($card)->pluck('currency')->all();
    expect($codes)->toContain('USD')->not->toContain('IDR');
    expect(collect($card)->firstWhere('currency', 'USD')['rate'])->toBe(0.0000625);
});

it('generates DJP 4.0 e-Faktur XML for a folio with charges', function () {
    $property = Property::create([
        'name' => 'Tax Hotel', 'slug' => 'tax-hotel', 'region_code' => 'ID-JK',
        'total_rooms' => 5, 'is_active' => true,
        'npwp' => '01.234.567.8-901.000', 'legal_name' => 'PT Tax Hotel',
    ]);
    $folio = Folio::create(['property_id' => $property->id, 'folio_no' => 'F-TAX-1', 'status' => 'open']);
    FolioCharge::create([
        'folio_id' => $folio->id, 'property_id' => $property->id,
        'charge_date' => now()->toDateString(), 'description' => 'Room 1 night',
        'category' => 'room', 'qty' => 1, 'amount' => 1110000, 'tax_amount' => 111000,
    ]);

    $gen = app(EfakturXmlGenerator::class);
    $out = $gen->generateForFolio($folio, '0002614000001');

    expect($out['success'])->toBeTrue();
    $xml = $xmlObj = $out['xml'];
    expect($xml)->toContain('<KodeTransaksi>04</KodeTransaksi>') // tamu non-NPWP
        ->and($xml)->toContain('<NomorFaktur>0002614000001</NomorFaktur>')
        ->and($xml)->toContain('<TotalDPP>1110000.00</TotalDPP>')
        ->and($xml)->toContain('<TotalPPN>111000.00</TotalPPN>')
        ->and($xml)->toContain('PT Tax Hotel');
    // well-formed XML
    expect(@simplexml_load_string($xml))->not->toBeFalse();
    expect(\App\Models\EFakturRecord::where('nomor_faktur', '0002614000001')->exists())->toBeTrue();
});
