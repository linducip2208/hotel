<?php

use App\Models\Property;
use App\Services\Ai\TranslationService;
use App\Services\Integrations\ProviderRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function fakeTranslationRegistry(object $fakeAdapter): ProviderRegistry
{
    return new class($fakeAdapter) extends ProviderRegistry {
        public function __construct(protected object $fake) {}

        public function forFeature(int $propertyId, string $feature)
        {
            return $this->fake;
        }
    };
}

function fakeTranslationAdapter(): object
{
    return new class {
        public bool $called = false;

        public function chat(array $messages, array $options = []): array
        {
            $this->called = true;

            return ['ok' => true, 'content' => 'TRANSLATED'];
        }
    };
}

it('fails soft without provider', function () {
    $property = Property::create(['name' => 'TR', 'slug' => 'tr-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);

    $result = app(TranslationService::class)->translate($property->id, 'Hello world', 'id');

    expect($result['ok'])->toBeFalse()->and($result)->toHaveKey('error');
});

it('rejects empty text without calling provider', function () {
    $fake = fakeTranslationAdapter();
    $service = new TranslationService(fakeTranslationRegistry($fake));

    $result = $service->translate(1, '   ', 'id');

    expect($result['ok'])->toBeFalse();
    expect($fake->called)->toBeFalse('empty text must be rejected before calling provider');
});

it('rejects unsupported locale without calling provider', function () {
    $fake = fakeTranslationAdapter();
    $service = new TranslationService(fakeTranslationRegistry($fake));

    $result = $service->translate(1, 'Hello world', 'xx');

    expect($result['ok'])->toBeFalse();
    expect($fake->called)->toBeFalse('unsupported locale must be rejected before calling provider');
});
