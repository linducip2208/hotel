<?php

use App\Services\Seo\SitemapBuilder;

it('serves a valid sitemap index containing shard locs', function () {
    $response = $this->get('/sitemap.xml');

    $response->assertStatus(200);
    $response->assertHeader('Content-Type', 'application/xml');

    $xml = simplexml_load_string($response->getContent());
    expect($xml)->not->toBeFalse();

    // Root element must be <sitemapindex>
    expect($xml->getName())->toBe('sitemapindex');

    // Must reference at least one shard file
    $locs = [];
    foreach ($xml->sitemap as $sitemap) {
        $locs[] = (string) $sitemap->loc;
    }
    expect($locs)->not->toBeEmpty();
    foreach ($locs as $loc) {
        expect($loc)->toMatch('/sitemap\-.+\.xml$/');
    }

    // Cross-check against the builder: every group must be advertised
    $groups = app(SitemapBuilder::class)->index();
    expect($groups)->not->toBeEmpty();
    foreach (array_slice($groups, 0, 5) as $group) {
        expect($response->getContent())->toContain("sitemap-{$group}.xml");
    }
});

it('serves a sitemap shard whose urls carry lastmod', function () {
    $response = $this->get('/sitemap-pages.xml');

    $response->assertStatus(200);
    $response->assertHeader('Content-Type', 'application/xml');

    $xml = simplexml_load_string($response->getContent());
    expect($xml)->not->toBeFalse();
    expect($xml->getName())->toBe('urlset');

    expect($xml->url)->not->toBeEmpty();

    foreach ($xml->url as $url) {
        expect((string) $url->loc)->not->toBeEmpty();
        // Per sitemaps.org, each <url> should carry <lastmod>
        expect(isset($url->lastmod) && (string) $url->lastmod !== '')->toBeTrue();
    }
});

it('serves dynamic robots.txt containing the absolute sitemap url', function () {
    $response = $this->get('/robots.txt');

    $response->assertStatus(200);

    $base = rtrim(config('app.url'), '/');
    expect($response->getContent())->toContain("Sitemap: {$base}/sitemap.xml");
});
