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

test('admin is focused exclusively on product verification in marketplace', function () {
    $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

    $response = $this->actingAs($admin)->get(route('marketplace'));
    $response->assertOk();

    // Must see Admin verification headlines and badges
    $response->assertSee('Verifikasi Produk Peternak');
    $response->assertDontSee('Bidang Pascapanen &amp; Pemasaran', false);
    $response->assertSee('Daftar Verifikasi Produk Peternak');
    $response->assertSee('Nama Produk');
    $response->assertSee('Status Verifikasi');
    $response->assertSee('Aksi Verifikasi');
    $response->assertDontSee('Kategori &amp; Wilayah', false);
    $response->assertDontSee('>Peternak Pengunggah</th>', false);
    $response->assertDontSee('Harga &amp; Stok', false);
    $response->assertSee('Menunggu Verifikasi');
    $response->assertSee('Total Produk Peternak');

    // Admin MUST NOT see customer shopping catalog and order buttons
    $response->assertDontSee('Katalog Belanja');
    $response->assertDontSee('Pesanan Saya');
    $response->assertDontSee('Riwayat Pesanan');
    $response->assertDontSee('Bebas Ongkir Subsidi Jatim');
});

test('admin accessing pesanan route is redirected to marketplace verification', function () {
    $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

    $response = $this->actingAs($admin)->get(route('pesanan'));
    $response->assertRedirect(route('marketplace'));
});

test('admin can filter pending and verified products and search in verification table', function () {
    $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
    $peternak = User::where('role', 'peternak')->first() ?? User::factory()->create(['role' => 'peternak']);
    $category = ProductCategory::first() ?? ProductCategory::create(['name' => 'Susu', 'slug' => 'susu']);
    $region = Region::first() ?? Region::create(['name' => 'Kabupaten Malang', 'province' => 'Jawa Timur']);

    $unverified = Product::create([
        'user_id' => $peternak->id,
        'product_category_id' => $category->id,
        'region_id' => $region->id,
        'name' => 'Produk Pending Khusus Uji',
        'slug' => 'produk-pending-khusus-uji-'.time(),
        'description' => 'Produk uji coba belum diverifikasi',
        'price' => 15000,
        'stock' => 10,
        'unit' => 'Liter',
        'is_verified' => false,
        'status' => 'active',
    ]);

    $verified = Product::create([
        'user_id' => $peternak->id,
        'product_category_id' => $category->id,
        'region_id' => $region->id,
        'name' => 'Produk Lolos Verifikasi Uji',
        'slug' => 'produk-lolos-verifikasi-uji-'.time(),
        'description' => 'Produk uji coba sudah diverifikasi',
        'price' => 20000,
        'stock' => 5,
        'unit' => 'Liter',
        'is_verified' => true,
        'status' => 'active',
    ]);

    // Filter pending
    $pendingResp = $this->actingAs($admin)->get(route('marketplace', ['verifikasi' => 'pending']));
    $pendingResp->assertOk();
    $pendingResp->assertSee('Produk Pending Khusus Uji');
    $pendingResp->assertDontSee('Produk Lolos Verifikasi Uji');

    // Filter verified
    $verifiedResp = $this->actingAs($admin)->get(route('marketplace', ['verifikasi' => 'verified']));
    $verifiedResp->assertOk();
    $verifiedResp->assertSee('Produk Lolos Verifikasi Uji');
    $verifiedResp->assertDontSee('Produk Pending Khusus Uji');

    // Search query
    $searchResp = $this->actingAs($admin)->get(route('marketplace', ['q' => 'Pending Khusus']));
    $searchResp->assertOk();
    $searchResp->assertSee('Produk Pending Khusus Uji');
    $searchResp->assertDontSee('Produk Lolos Verifikasi Uji');
});

test('admin cannot upload products to sell in marketplace', function () {
    $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
    $category = ProductCategory::first();

    $response = $this->actingAs($admin)->post(route('marketplace.products.store'), [
        'name' => 'Admin Product Illegal',
        'product_category_id' => $category?->id ?? 1,
        'price' => 50000,
        'stock' => 10,
        'unit' => 'Kg',
    ]);

    $response->assertStatus(403);
});

test('admin can see product detail button and modal in marketplace verification table', function () {
    $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
    $peternak = User::where('role', 'peternak')->first() ?? User::factory()->create(['role' => 'peternak']);
    $category = ProductCategory::first() ?? ProductCategory::create(['name' => 'Susu', 'slug' => 'susu']);
    $region = Region::first() ?? Region::create(['name' => 'Kabupaten Malang', 'province' => 'Jawa Timur']);

    $product = Product::create([
        'user_id' => $peternak->id,
        'product_category_id' => $category->id,
        'region_id' => $region->id,
        'name' => 'Produk Detail Admin Test',
        'slug' => 'produk-detail-admin-test-'.time(),
        'description' => 'Deskripsi rinci spesifikasi mutu produk untuk admin',
        'price' => 35000,
        'stock' => 25,
        'unit' => 'Liter',
        'is_verified' => false,
        'status' => 'active',
    ]);

    $response = $this->actingAs($admin)->get(route('marketplace'));
    $response->assertOk();
    $response->assertSee('Detail');
    $response->assertSee('product-detail-modal-'.$product->id);
    $response->assertSee('Deskripsi rinci spesifikasi mutu produk untuk admin');
    $response->assertSee('Detail Verifikasi Produk');
    $response->assertSee('Deskripsi Produk');
    $response->assertSee('Ulasan Produk');
    $response->assertSee('Standar ASUH');
    $response->assertDontSee('Standar Mutu ASUH');
    $response->assertSee('Paket Tersedia');
});

test('admin can reject a pending or active product with reason and filter rejected list', function () {
    $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
    $peternak = User::where('role', 'peternak')->first() ?? User::factory()->create(['role' => 'peternak']);
    $category = ProductCategory::first() ?? ProductCategory::create(['name' => 'Susu', 'slug' => 'susu']);
    $region = Region::first() ?? Region::create(['name' => 'Kabupaten Malang', 'province' => 'Jawa Timur']);

    $product = Product::create([
        'user_id' => $peternak->id,
        'product_category_id' => $category->id,
        'region_id' => $region->id,
        'name' => 'Produk Akan Ditolak Admin',
        'slug' => 'produk-akan-ditolak-'.time(),
        'description' => 'Foto buram dan takaran kemasan tidak sesuai',
        'price' => 40000,
        'stock' => 15,
        'unit' => 'Pack',
        'is_verified' => false,
        'status' => 'active',
    ]);

    $response = $this->actingAs($admin)->patch(route('marketplace.products.reject', $product), [
        'rejection_reason' => 'Foto produk buram dan informasi berat bersih kemasan belum tercantum.',
        'tab' => 'verifikasi',
    ]);

    $response->assertRedirect(route('marketplace', ['tab' => 'verifikasi']));
    $response->assertSessionHas('success');

    $fresh = $product->fresh();
    expect($fresh->is_verified)->toBeFalse();
    expect($fresh->verification_status)->toBe('rejected');
    expect($fresh->rejection_reason)->toBe('Foto produk buram dan informasi berat bersih kemasan belum tercantum.');
    expect($fresh->status)->toBe('inactive');

    // Rejected products must stay hidden from public marketplace catalog and overview detail
    $this->get(route('overview.marketplace', ['q' => 'Akan Ditolak']))
        ->assertDontSee('Produk Akan Ditolak Admin');
    $this->get(route('overview.marketplace.show', $fresh))
        ->assertNotFound();

    // Admin sees rejected filter tab and rejection reason
    $rejectedList = $this->actingAs($admin)->get(route('marketplace', ['verifikasi' => 'rejected']));
    $rejectedList->assertOk();
    $rejectedList->assertSee('Produk Akan Ditolak Admin');
    $rejectedList->assertSee('Ditolak');
    $rejectedList->assertSee('Foto produk buram');

    // Pending filter no longer includes the rejected product
    $pendingList = $this->actingAs($admin)->get(route('marketplace', ['verifikasi' => 'pending']));
    $pendingList->assertDontSee('Produk Akan Ditolak Admin');
});

test('admin rejection validates required reason and forbids non-admin users', function () {
    $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
    $peternak = User::where('role', 'peternak')->first() ?? User::factory()->create(['role' => 'peternak']);
    $category = ProductCategory::first() ?? ProductCategory::create(['name' => 'Susu', 'slug' => 'susu']);
    $region = Region::first() ?? Region::create(['name' => 'Kabupaten Malang', 'province' => 'Jawa Timur']);

    $product = Product::create([
        'user_id' => $peternak->id,
        'product_category_id' => $category->id,
        'region_id' => $region->id,
        'name' => 'Produk Validasi Tolak',
        'slug' => 'produk-validasi-tolak-'.time(),
        'price' => 25000,
        'stock' => 10,
        'unit' => 'Kg',
        'is_verified' => false,
        'status' => 'active',
    ]);

    // Peternak is forbidden from rejecting
    $this->actingAs($peternak)->patch(route('marketplace.products.reject', $product), [
        'rejection_reason' => 'Ditolak oleh user yang salah.',
    ])->assertForbidden();

    // Empty / missing reason fails validation
    $this->actingAs($admin)->from(route('marketplace'))->patch(route('marketplace.products.reject', $product), [
        'rejection_reason' => '',
    ])->assertRedirect(route('marketplace'))
        ->assertSessionHasErrors([
            'rejection_reason' => 'Alasan penolakan produk wajib diisi agar peternak mengetahui bagian yang harus diperbaiki.',
        ]);

    expect($product->fresh()->verification_status)->toBe('pending');
});

test('peternak sees rejection reason and resubmits to pending queue after editing product', function () {
    $peternak = User::where('role', 'peternak')->first() ?? User::factory()->create(['role' => 'peternak']);
    $category = ProductCategory::first() ?? ProductCategory::create(['name' => 'Susu', 'slug' => 'susu']);
    $region = Region::first() ?? Region::create(['name' => 'Kabupaten Malang', 'province' => 'Jawa Timur']);

    $product = Product::create([
        'user_id' => $peternak->id,
        'product_category_id' => $category->id,
        'region_id' => $region->id,
        'name' => 'Produk Ditolak Untuk Perbaikan',
        'slug' => 'produk-perbaikan-'.time(),
        'price' => 30000,
        'stock' => 12,
        'unit' => 'Pack',
        'is_verified' => false,
        'verification_status' => 'rejected',
        'rejection_reason' => 'Mohon lengkapi deskripsi berat bersih kemasan.',
        'status' => 'inactive',
    ]);

    $peternakView = $this->actingAs($peternak)->get(route('marketplace'));
    $peternakView->assertOk();
    $peternakView->assertSee('Ditolak Admin');
    $peternakView->assertSee('Mohon lengkapi deskripsi berat bersih kemasan.');

    // Peternak edits product -> automatically resets back to pending queue
    $updateResp = $this->actingAs($peternak)->put(route('marketplace.products.update', $product), [
        'name' => 'Produk Perbaikan Lengkap (500gr)',
        'product_category_id' => $category->id,
        'region_id' => $region->id,
        'price' => 30000,
        'stock' => 12,
        'unit' => 'Pack (500gr)',
        'description' => 'Berat bersih 500gr sudah tercantum lengkap dan higienis.',
    ]);

    $updateResp->assertRedirect(route('marketplace'));

    $fresh = $product->fresh();
    expect($fresh->verification_status)->toBe('pending');
    expect($fresh->is_verified)->toBeFalse();
    expect($fresh->rejection_reason)->toBeNull();
    expect($fresh->status)->toBe('active');
});

test('admin only sees reject button for pending products and not for verified or rejected products', function () {
    $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
    $peternak = User::where('role', 'peternak')->first() ?? User::factory()->create(['role' => 'peternak']);
    $category = ProductCategory::first() ?? ProductCategory::create(['name' => 'Susu', 'slug' => 'susu']);
    $region = Region::first() ?? Region::create(['name' => 'Kabupaten Malang', 'province' => 'Jawa Timur']);

    $verifiedProduct = Product::create([
        'user_id' => $peternak->id,
        'product_category_id' => $category->id,
        'region_id' => $region->id,
        'name' => 'Produk Verified Tanpa Tombol Tolak',
        'slug' => 'produk-verified-tanpa-tolak-'.time(),
        'price' => 45000,
        'stock' => 20,
        'unit' => 'Pack',
        'is_verified' => true,
        'status' => 'active',
    ]);

    $pendingProduct = Product::create([
        'user_id' => $peternak->id,
        'product_category_id' => $category->id,
        'region_id' => $region->id,
        'name' => 'Produk Pending Dengan Tombol Tolak',
        'slug' => 'produk-pending-dengan-tolak-'.time(),
        'price' => 35000,
        'stock' => 15,
        'unit' => 'Pack',
        'is_verified' => false,
        'status' => 'active',
    ]);

    $rejectedProduct = Product::create([
        'user_id' => $peternak->id,
        'product_category_id' => $category->id,
        'region_id' => $region->id,
        'name' => 'Produk Rejected Tanpa Tombol Tolak',
        'slug' => 'produk-rejected-tanpa-tolak-'.time(),
        'price' => 30000,
        'stock' => 10,
        'unit' => 'Pack',
        'is_verified' => false,
        'verification_status' => 'rejected',
        'rejection_reason' => 'Kemasan perlu label tanggal kedaluwarsa.',
        'status' => 'inactive',
    ]);

    $verifiedResponse = $this->actingAs($admin)->get(route('marketplace', ['verifikasi' => 'verified', 'q' => 'Produk Verified Tanpa Tombol Tolak']));
    $verifiedResponse->assertSee('Produk Verified Tanpa Tombol Tolak');
    $verifiedResponse->assertDontSee(route('marketplace.products.reject', $verifiedProduct), false);
    $verifiedResponse->assertDontSee('title="Tolak verifikasi produk ini"', false);

    $pendingResponse = $this->actingAs($admin)->get(route('marketplace', ['verifikasi' => 'pending', 'q' => 'Produk Pending Dengan Tombol Tolak']));
    $pendingResponse->assertSee('Produk Pending Dengan Tombol Tolak');
    $pendingResponse->assertSee(route('marketplace.products.reject', $pendingProduct), false);
    $pendingResponse->assertSee('title="Tolak verifikasi produk ini"', false);

    $rejectedResponse = $this->actingAs($admin)->get(route('marketplace', ['verifikasi' => 'rejected', 'q' => 'Produk Rejected Tanpa Tombol Tolak']));
    $rejectedResponse->assertSee('Produk Rejected Tanpa Tombol Tolak');
    $rejectedResponse->assertDontSee(route('marketplace.products.reject', $rejectedProduct), false);
});
