<?php

use App\Services\Seo\SitemapBuilder;
use App\Support\SeoData;

function sitemapChunksFixture(): array
{
    $builder = app(SitemapBuilder::class);

    $ref = new ReflectionMethod($builder, 'patternGroups');
    $ref->setAccessible(true);
    $groups = $ref->invoke($builder);

    $chunked = [];
    foreach ($groups as $name => $estimate) {
        $expected = (int) ceil($estimate / SitemapBuilder::MAX_URLS_PER_SITEMAP);
        if ($expected > 1) {
            $chunked[$name] = $expected;
        }
    }

    return [$builder, $groups, $chunked];
}

it('splits oversized groups into sequential 50K shards', function () {
    [$builder, , $chunked] = sitemapChunksFixture();

    // Precondition: fixture data really has groups over the 50K protocol limit.
    expect($chunked)->not->toBeEmpty();

    $index = $builder->index();

    foreach ($chunked as $base => $shards) {
        // Bare base name must NOT be advertised; only numbered shards.
        expect($index)->not->toContain($base);

        for ($i = 1; $i <= $shards; $i++) {
            expect($index)->toContain("{$base}-{$i}");
        }
        // No trailing shard beyond the expected count.
        expect($index)->not->toContain("{$base}-".($shards + 1));
    }
});

it('serves shard urls consistent with the advertised index', function () {
    [$builder, , $chunked] = sitemapChunksFixture();

    foreach ($chunked as $base => $shards) {
        $full = $builder->urlsForGroup($base);
        $fullLocs = array_column($full, 'loc');

        $seen = [];
        for ($i = 1; $i <= $shards; $i++) {
            $shard = $builder->urlsForGroup("{$base}-{$i}");

            // Protocol limit: max 50K urls per shard file.
            expect(count($shard))->toBeLessThanOrEqual(SitemapBuilder::MAX_URLS_PER_SITEMAP);

            // Shards must partition the full set: no overlaps...
            foreach ($shard as $url) {
                expect(isset($seen[$url['loc']]))->toBeFalse();
                $seen[$url['loc']] = true;
            }
        }

        // ...and their union must equal the full group url set.
        $union = array_keys($seen);
        sort($union);
        sort($fullLocs);
        expect($union)->toEqual($fullLocs);
    }
});

it('serves real urls for groups whose canonical name ends in a number', function () {
    $builder = app(SitemapBuilder::class);

    expect($builder->index())->toContain('pseo-super-mega-1');
    expect($builder->index())->toContain('pseo-super-mega-2');

    expect($builder->urlsForGroup('pseo-super-mega-1'))->not->toBeEmpty();
    expect($builder->urlsForGroup('pseo-super-mega-2'))->not->toBeEmpty();
    expect(count($builder->urlsForGroup('pseo-super-mega-1')))
        ->toBe(count(SeoData::allSuperMegaUrls()));
    expect(count($builder->urlsForGroup('pseo-super-mega-2')))
        ->toBe(count(SeoData::allSuperMegaUrls2()));
});

it('reports a total url count matching the actual served urls', function () {
    $builder = app(SitemapBuilder::class);

    $pg = new ReflectionMethod($builder, 'patternGroups');
    $pg->setAccessible(true);
    $raw = new ReflectionMethod($builder, 'rawUrlsForGroup');
    $raw->setAccessible(true);

    $actual = 0;
    foreach (array_keys($pg->invoke($builder)) as $base) {
        $actual += count($raw->invoke($builder, $base));
    }

    expect($builder->totalUrlCount())->toBe($actual);
});
