<?php

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->promoCat = BlogCategory::create([
        'name' => 'Promo',
        'slug' => 'promo',
        'description' => 'Promo hotel',
    ]);

    $this->wisataCat = BlogCategory::create([
        'name' => 'Wisata',
        'slug' => 'wisata',
        'description' => 'Panduan wisata',
    ]);

    $this->published = BlogPost::create([
        'category_id' => $this->promoCat->id,
        'title' => 'Promo Akhir Tahun Menginap Hemat',
        'slug' => 'promo-akhir-tahun-menginap-hemat',
        'excerpt' => 'Ringkasan promo akhir tahun.',
        'content' => 'Isi lengkap promo akhir tahun.',
        'is_published' => true,
        'published_at' => now()->subDay(),
    ]);

    $this->otherPublished = BlogPost::create([
        'category_id' => $this->wisataCat->id,
        'title' => 'Wisata Pantai Terbaik Indonesia',
        'slug' => 'wisata-pantai-terbaik-indonesia',
        'excerpt' => 'Ringkasan wisata pantai.',
        'content' => 'Isi lengkap wisata pantai.',
        'is_published' => true,
        'published_at' => now()->subDays(2),
    ]);

    $this->draft = BlogPost::create([
        'category_id' => $this->promoCat->id,
        'title' => 'Draft Rahasia Belum Rilis',
        'slug' => 'draft-rahasia-belum-rilis',
        'excerpt' => 'Ringkasan draft.',
        'content' => 'Isi draft yang belum rilis.',
        'is_published' => false,
        'published_at' => null,
    ]);
});

it('index menampilkan post published saja dan menyembunyikan draft', function () {
    $r = $this->get(route('blog.index'));
    $r->assertOk();
    $r->assertSee($this->published->title);
    $r->assertSee($this->otherPublished->title);
    $r->assertDontSee($this->draft->title);
});

it('index menyembunyikan post terjadwal masa depan', function () {
    $scheduled = BlogPost::create([
        'category_id' => $this->promoCat->id,
        'title' => 'Post Terjadwal Besok Pagi',
        'slug' => 'post-terjadwal-besok-pagi',
        'excerpt' => 'Ringkasan terjadwal.',
        'content' => 'Isi terjadwal.',
        'is_published' => true,
        'published_at' => now()->addDay(),
    ]);

    $r = $this->get(route('blog.index'));
    $r->assertOk();
    $r->assertDontSee($scheduled->title);
});

it('show menampilkan post published', function () {
    $r = $this->get(route('blog.show', $this->published->slug));
    $r->assertOk();
    $r->assertSee($this->published->title);
});

it('show slug tak valid mengembalikan 404', function () {
    $this->get(route('blog.show', 'slug-tidak-ada-xyz'))->assertNotFound();
});

it('show menyembunyikan draft dengan 404', function () {
    $this->get(route('blog.show', $this->draft->slug))->assertNotFound();
});

it('halaman kategori memfilter post dengan benar', function () {
    $r = $this->get(route('blog.category', $this->promoCat->slug));
    $r->assertOk();
    $r->assertSee($this->published->title);
    $r->assertDontSee($this->draft->title);

    // Filter utama: koleksi posts hanya berisi kategori promo.
    // (Judul kategori lain masih boleh muncul di sidebar "Artikel Terbaru".)
    $titles = collect($r->viewData('posts')->items())->pluck('title')->all();
    expect($titles)->toContain($this->published->title)
        ->and($titles)->not->toContain($this->otherPublished->title)
        ->and($titles)->not->toContain($this->draft->title);
});

it('halaman kategori slug tak valid mengembalikan 404', function () {
    $this->get(route('blog.category', 'kategori-tidak-ada-xyz'))->assertNotFound();
});

it('feed rss valid dan hanya memuat post published', function () {
    $r = $this->get(route('blog.feed'));
    $r->assertOk();

    $contentType = $r->headers->get('Content-Type');
    expect($contentType)->toContain('application/rss+xml');

    $xml = @simplexml_load_string($r->getContent());
    expect($xml)->not->toBeFalse('Feed bukan XML valid');

    $body = $r->getContent();
    expect($body)->toContain($this->published->title)
        ->and($body)->toContain($this->otherPublished->title)
        ->and($body)->not->toContain($this->draft->title);
});
