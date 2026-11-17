<?php

use App\Services\Seo\SchemaBuilder;

beforeEach(function () {
    $this->builder = new SchemaBuilder;
});

function encodeDecode(array $schema): array
{
    $json = json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    expect($json)->toBeString('json_encode gagal');

    $decoded = json_decode($json, true);
    expect(json_last_error())->toBe(JSON_ERROR_NONE, 'JSON-LD tidak valid: '.json_last_error_msg());

    return $decoded;
}

it('itemList menghasilkan JSON-LD ItemList valid', function () {
    $schema = $this->builder->itemList('Hotel Populer', [
        ['@type' => 'Hotel', 'name' => 'Hotel A'],
        ['@type' => 'Hotel', 'name' => 'Hotel B'],
    ]);

    $decoded = encodeDecode($schema);

    expect($decoded['@context'])->toBe('https://schema.org')
        ->and($decoded['@type'])->toBe('ItemList')
        ->and($decoded['itemListElement'])->toHaveCount(2)
        ->and($decoded['itemListElement'][0]['@type'])->toBe('ListItem')
        ->and($decoded['itemListElement'][0]['position'])->toBe(1)
        ->and($decoded['itemListElement'][1]['position'])->toBe(2);
});

it('faqPage menghasilkan JSON-LD FAQ valid', function () {
    $schema = $this->builder->faqPage([
        ['q' => 'Jam check-in?', 'a' => 'Pukul 14:00.'],
        ['q' => 'Ada WiFi?', 'a' => 'Gratis di semua kamar.'],
    ]);

    $decoded = encodeDecode($schema);

    expect($decoded['@context'])->toBe('https://schema.org')
        ->and($decoded['@type'])->toBe('FAQPage')
        ->and($decoded['mainEntity'])->toHaveCount(2)
        ->and($decoded['mainEntity'][0]['@type'])->toBe('Question')
        ->and($decoded['mainEntity'][0]['acceptedAnswer']['@type'])->toBe('Answer');
});

it('breadcrumb menghasilkan JSON-LD BreadcrumbList valid', function () {
    $schema = $this->builder->breadcrumb([
        ['name' => 'Home', 'url' => 'https://example.com'],
        ['name' => 'Hotel', 'url' => 'https://example.com/hotel'],
    ]);

    $decoded = encodeDecode($schema);

    expect($decoded['@type'])->toBe('BreadcrumbList')
        ->and($decoded['itemListElement'][0]['position'])->toBe(1)
        ->and($decoded['itemListElement'][0]['name'])->toBe('Home');
});

it('escape karakter khusus aman (roundtrip JSON utuh)', function () {
    $evil = 'Hotel "Mewah" <script>alert(1)</script> & co. — ü ☕';
    $schema = $this->builder->itemList($evil, [
        ['@type' => 'Hotel', 'name' => $evil],
    ]);

    $decoded = encodeDecode($schema);

    expect($decoded['name'])->toBe($evil)
        ->and($decoded['itemListElement'][0]['item']['name'])->toBe($evil);

    $faq = $this->builder->faqPage([
        ['q' => $evil, 'a' => 'Jawab "kuote" <b>&</b>'],
    ]);
    $decodedFaq = encodeDecode($faq);
    expect($decodedFaq['mainEntity'][0]['name'])->toBe($evil);
});

it('input kosong fallback aman tanpa error', function () {
    $list = encodeDecode($this->builder->itemList('Kosong', []));
    expect($list['@type'])->toBe('ItemList')
        ->and($list['itemListElement'])->toBe([]);

    $faq = encodeDecode($this->builder->faqPage([]));
    expect($faq['@type'])->toBe('FAQPage')
        ->and($faq['mainEntity'])->toBe([]);

    $crumb = encodeDecode($this->builder->breadcrumb([]));
    expect($crumb['@type'])->toBe('BreadcrumbList')
        ->and($crumb['itemListElement'])->toBe([]);
});

it('mendokumentasikan tidak adanya dispatcher tipe tak dikenal / article', function () {
    // SchemaBuilder saat ini tidak punya method generik generate(type)
    // maupun article(); tipe tak dikenal tidak punya fallback aman.
    // Test ini hanya mendokumentasikan celah (lolos), bukan menguji fallback.
    expect(method_exists($this->builder, 'generate'))->toBeFalse()
        ->and(method_exists($this->builder, 'article'))->toBeFalse();
});
