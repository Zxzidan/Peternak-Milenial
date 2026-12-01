<?php

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Region;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
});

test('landing page displays navigation and ecosystem overview links', function () {
    $response = $this->get(route('landing'));

    $response->assertOk();
    $response->assertSee(route('overview.marketplace'));
    $response->assertSee(route('overview.lms'));
    $response->assertSee(route('overview.layanan'));
    $response->assertSee('Lihat Overview Marketplace');
    $response->assertSee('Lihat Overview LMS');
});

test('marketplace overview page renders publicly and hides unverified products', function () {
    $seller = User::where('role', 'peternak')->first() ?? User::factory()->create(['role' => 'peternak']);
    $category = ProductCategory::first();
    $region = Region::first();

    $verifiedProduct = Product::create([
        'user_id' => $seller->id,
        'product_category_id' => $category->id,
        'region_id' => $region->id,
        'name' => 'Susu Segar Terverifikasi Overview',
        'slug' => 'susu-segar-overview-'.time(),
        'description' => 'Produk resmi siap tayang di etalase overview.',
        'price' => 28000,
        'stock' => 25,
        'unit' => 'Liter',
        'is_verified' => true,
        'status' => 'active',
    ]);

    $unverifiedProduct = Product::create([
        'user_id' => $seller->id,
        'product_category_id' => $category->id,
        'region_id' => $region->id,
        'name' => 'Produk Rahasia Belum Diverifikasi',
        'slug' => 'produk-rahasia-'.time(),
        'description' => 'Tidak boleh muncul sebelum verifikasi dinas.',
        'price' => 45000,
        'stock' => 10,
        'unit' => 'Kg',
        'is_verified' => false,
        'status' => 'active',
    ]);

    $response = $this->get(route('overview.marketplace', ['q' => 'Terverifikasi Overview']));

    $response->assertOk();
    $response->assertSee('Komoditas Ternak Segar');
    $response->assertDontSee('MARKETPLACE PETERNAK MILENIAL');
    $response->assertDontSee('Produk Terverifikasi Dinas');
    $response->assertSee('Filters');
    $response->assertSee($verifiedProduct->name);
    $response->assertSee(route('overview.marketplace.show', $verifiedProduct));
    $response->assertDontSee($unverifiedProduct->name);
    $response->assertDontSee('Produk Pilihan');
    $response->assertSee(route('login', ['intent' => 'beli']), false);
});

test('marketplace overview supports category and price range filters', function () {
    $seller = User::where('role', 'peternak')->first() ?? User::factory()->create(['role' => 'peternak']);
    $categories = ProductCategory::take(2)->get();
    $catFirst = $categories->first();
    $catSecond = $categories->last();
    $region = Region::first();

    Product::create([
        'user_id' => $seller->id,
        'product_category_id' => $catFirst->id,
        'region_id' => $region->id,
        'name' => 'Produk Filter Hemat',
        'slug' => 'produk-filter-hemat-'.time(),
        'price' => 15000,
        'stock' => 10,
        'unit' => 'Pack',
        'is_verified' => true,
        'status' => 'active',
    ]);

    Product::create([
        'user_id' => $seller->id,
        'product_category_id' => $catSecond->id,
        'region_id' => $region->id,
        'name' => 'Produk Filter Premium',
        'slug' => 'produk-filter-premium-'.time(),
        'price' => 150000,
        'stock' => 5,
        'unit' => 'Kg',
        'is_verified' => true,
        'status' => 'active',
    ]);

    $response = $this->get(route('overview.marketplace', [
        'kategori' => [$catFirst->slug],
        'min_price' => 10000,
        'max_price' => 30000,
    ]));

    $response->assertOk();
    $response->assertSee('Produk Filter Hemat');
    $response->assertDontSee('Produk Filter Premium');
});

test('guests clicking buy on marketplace overview or catalog are directed to login first', function () {
    $loginIntentUrl = route('login', ['intent' => 'beli']);

    $overviewGuest = $this->get(route('overview.marketplace'));
    $overviewGuest->assertOk();
    $overviewGuest->assertSee($loginIntentUrl, false);

    $catalogGuest = $this->get(route('marketplace'));
    $catalogGuest->assertOk();
    $catalogGuest->assertSee($loginIntentUrl, false);
    $catalogGuest->assertDontSee('onclick="openBuyModal(', false);

    $loginPage = $this->get($loginIntentUrl);
    $loginPage->assertOk();
    $loginPage->assertSee('Silakan masuk terlebih dahulu menggunakan akun');
});

test('authenticated buyer sees direct purchase triggers on overview and catalog', function () {
    $buyer = User::where('role', 'umum')->first() ?? User::factory()->create(['role' => 'umum']);

    $overviewBuyer = $this->actingAs($buyer)->get(route('overview.marketplace'));
    $overviewBuyer->assertOk();
    $overviewBuyer->assertSee(route('marketplace'));
    $overviewBuyer->assertDontSee(route('login', ['intent' => 'beli']), false);

    $catalogBuyer = $this->actingAs($buyer)->get(route('marketplace'));
    $catalogBuyer->assertOk();
    $catalogBuyer->assertSee('openBuyModal(');

    $firstProduct = Product::where('status', 'active')->where('is_verified', true)->first();
    if ($firstProduct) {
        $detailBuyer = $this->actingAs($buyer)->get(route('overview.marketplace.show', $firstProduct));
        $detailBuyer->assertOk();
        $detailBuyer->assertSee(route('marketplace', ['q' => $firstProduct->name]));
        $detailBuyer->assertDontSee(route('login', ['intent' => 'beli']), false);
    }
});

test('marketplace overview product detail displays description reviews seller info and redirects guests on buy', function () {
    $product = Product::where('status', 'active')->where('is_verified', true)->firstOrFail();

    $response = $this->get(route('overview.marketplace.show', $product));

    $response->assertOk();
    $response->assertSee('Detail Produk');
    $response->assertSee($product->name);
    $response->assertSee('Deskripsi Produk');
    $response->assertSee('Ulasan Produk');
    $response->assertSee('Tambah Keranjang');
    $response->assertSee('Beli Sekarang');
    $response->assertSee('Hubungi Toko');
    $response->assertSee(route('login', ['intent' => 'beli']), false);
});

test('marketplace overview product detail returns 404 for unverified products', function () {
    $seller = User::where('role', 'peternak')->first() ?? User::factory()->create(['role' => 'peternak']);
    $category = ProductCategory::first();
    $region = Region::first();

    $unverified = Product::create([
        'user_id' => $seller->id,
        'product_category_id' => $category->id,
        'region_id' => $region->id,
        'name' => 'Produk Belum Verifikasi Detail',
        'slug' => 'produk-belum-verif-detail-'.time(),
        'description' => 'Tidak boleh tampil di detail overview publik.',
        'price' => 30000,
        'stock' => 5,
        'unit' => 'Pack',
        'is_verified' => false,
        'status' => 'active',
    ]);

    $this->get(route('overview.marketplace.show', $unverified))->assertNotFound();
});

test('lms overview page renders publicly with trainings and learning materials', function () {
    $response = $this->get(route('overview.lms'));

    $response->assertOk();
    $response->assertSee('Pembelajaran Mandiri, Kelas Zoom');
    $response->assertDontSee('LMS & BIMBINGAN TEKNIS (BIMTEK)');
    $response->assertDontSee('Program Terbuka');
    $response->assertSee('Video & Modul Mandiri');
    $response->assertSee('E-Sertifikat Resmi Dinas');
    $response->assertSee(route('pelatihan'));
});

test('layanan overview page renders publicly with veterinarians prices and exhibitions', function () {
    $response = $this->get(route('overview.layanan'));

    $response->assertOk();
    $response->assertSee('Kesehatan Hewan, Rujukan Harga');
    $response->assertDontSee('EKOSISTEM LAYANAN TERPADU');
    $response->assertDontSee('Kab/Kota Terintegrasi');
    $response->assertSee('Konsultasi Dokter Puskeswan');
    $response->assertSee('Rujukan Harga Komoditas');
    $response->assertSee('Pameran Ternak & Agenda Kegiatan Dinas');
    $response->assertSee(route('harga-komoditas'));
    $response->assertSee(route('pameran'));
});
