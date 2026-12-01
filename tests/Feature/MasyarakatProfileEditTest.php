<?php

use App\Models\PeternakProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
});

test('guests cannot access or update profile routes', function () {
    $this->get(route('profile.edit'))->assertRedirect(route('login'));
    $this->put(route('profile.update'), ['name' => 'Anon', 'email' => 'anon@example.com'])
        ->assertRedirect(route('login'));
    $this->put(route('profile.password.update'), [
        'current_password' => 'secret123',
        'password' => 'newpass123',
        'password_confirmation' => 'newpass123',
    ])->assertRedirect(route('login'));
});

test('masyarakat sees edit profile link in navbar dropdown and can view profile edit page', function () {
    $masyarakat = User::factory()->create([
        'name' => 'Budi Santoso',
        'email' => 'budi.profil@example.com',
        'phone_number' => '085712345678',
        'alamat' => 'Jl. Ahmad Yani No. 10, Surabaya',
        'role' => 'umum',
    ]);

    $response = $this->actingAs($masyarakat)->get(route('profile.edit'));

    $response->assertOk();
    $response->assertSee(route('profile.edit'));
    $response->assertSee('Edit Profil');
    $response->assertSee('Profil & Pengaturan Akun');
    $response->assertSee('Budi Santoso');
    $response->assertSee('budi.profil@example.com');
    $response->assertSee('Jl. Ahmad Yani No. 10, Surabaya');
});

test('masyarakat can update profile information without changing role and checkout prefills saved address', function () {
    $masyarakat = User::factory()->create([
        'name' => 'Budi Santoso',
        'email' => 'budi.lama@example.com',
        'phone_number' => '085700000001',
        'role' => 'umum',
        'is_active' => true,
    ]);

    $response = $this->actingAs($masyarakat)->put(route('profile.update'), [
        'name' => 'Budi Santoso Putra',
        'email' => 'budi.baru@example.com',
        'phone_number' => '085799998888',
        'birth_date' => '1998-05-14',
        'alamat' => 'Jl. Darmo Permai Selatan No. 88, Surabaya',
        'role' => 'admin',
    ]);

    $response->assertRedirect(route('profile.edit'));
    $response->assertSessionHas('success');

    $fresh = $masyarakat->fresh();
    expect($fresh->name)->toBe('Budi Santoso Putra');
    expect($fresh->email)->toBe('budi.baru@example.com');
    expect($fresh->phone_number)->toBe('085799998888');
    expect($fresh->birth_date?->format('Y-m-d'))->toBe('1998-05-14');
    expect($fresh->alamat)->toBe('Jl. Darmo Permai Selatan No. 88, Surabaya');
    expect($fresh->role)->toBe('umum');

    $marketplaceResp = $this->actingAs($fresh)->get(route('marketplace'));
    $marketplaceResp->assertSee('Jl. Darmo Permai Selatan No. 88, Surabaya');
    $marketplaceResp->assertSee('085799998888');
});

test('profile update rejects duplicate email belonging to another user', function () {
    $other = User::factory()->create([
        'email' => 'terpakai@example.com',
        'role' => 'umum',
    ]);

    $masyarakat = User::factory()->create([
        'email' => 'sendiri@example.com',
        'role' => 'umum',
    ]);

    $response = $this->actingAs($masyarakat)
        ->from(route('profile.edit'))
        ->put(route('profile.update'), [
            'name' => 'Nama Valid',
            'email' => $other->email,
        ]);

    $response->assertRedirect(route('profile.edit'));
    $response->assertSessionHasErrors('email');
    expect($masyarakat->fresh()->email)->toBe('sendiri@example.com');
});

test('masyarakat can update password with valid current password and rejects invalid current password', function () {
    $masyarakat = User::factory()->create([
        'role' => 'umum',
        'password' => Hash::make('oldpass123'),
    ]);

    $failResponse = $this->actingAs($masyarakat)
        ->from(route('profile.edit'))
        ->put(route('profile.password.update'), [
            'current_password' => 'wrongpass',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ]);

    $failResponse->assertRedirect(route('profile.edit'));
    $failResponse->assertSessionHasErrors('current_password');
    expect(Hash::check('oldpass123', $masyarakat->fresh()->password))->toBeTrue();

    $successResponse = $this->actingAs($masyarakat)->put(route('profile.password.update'), [
        'current_password' => 'oldpass123',
        'password' => 'newpass123',
        'password_confirmation' => 'newpass123',
    ]);

    $successResponse->assertRedirect(route('profile.edit'));
    $successResponse->assertSessionHas('success');
    expect(Hash::check('newpass123', $masyarakat->fresh()->password))->toBeTrue();
});

test('masyarakat dashboard works reliably across cold and warm database cache requests', function () {
    Config::set('cache.default', 'database');
    Cache::store('database')->flush();

    $masyarakat = User::where('role', 'umum')->first() ?? User::factory()->create(['role' => 'umum']);

    $first = $this->actingAs($masyarakat)->get(route('dashboard'));
    $first->assertOk();
    $first->assertSee('Rekomendasi Produk Pilihan Hari Ini');

    $second = $this->actingAs($masyarakat)->get(route('dashboard'));
    $second->assertOk();
    $second->assertSee('Rekomendasi Produk Pilihan Hari Ini');
});

test('peternak sees edit profil instead of profil peternak in dropdown and can add update delete livestock in profile', function () {
    $peternak = User::factory()->create([
        'name' => 'Randy Zidan',
        'email' => 'randy.profil@example.com',
        'phone_number' => '082131466947',
        'nik' => '3578052209800026',
        'kabupaten' => 'Kabupaten Nganjuk',
        'kecamatan' => 'Berbek',
        'desa' => 'Tiripan',
        'livestock_type' => 'Bebek / Itik',
        'livestock_count' => 150,
        'role' => 'peternak',
    ]);

    PeternakProfile::create([
        'user_id' => $peternak->id,
        'farm_name' => 'Berkah Tiripan Lama',
        'nik' => '3578052209800026',
        'verification_status' => 'verified',
    ]);

    $page = $this->actingAs($peternak)->get(route('profile.edit'));

    $page->assertSee(route('profile.edit'));
    $page->assertSee('Edit Profil');
    $page->assertDontSee('Profil Peternak');
    $page->assertSee('Berkah Tiripan Lama');
    $page->assertSee('Tambah Hewan Ternak');
    $page->assertSee('Bebek / Itik');
    $page->assertSee('150');

    // Tambah + Update livestock rows
    $updateResp = $this->actingAs($peternak)->put(route('profile.update'), [
        'name' => 'Randy Zidan Pratama',
        'email' => 'randy.profil@example.com',
        'phone_number' => '082199990000',
        'nik' => '3578052209800026',
        'farm_name' => 'Peternakan Berkah Tiripan Baru',
        'kabupaten' => 'Kabupaten Nganjuk',
        'kecamatan' => 'Berbek',
        'desa' => 'Tiripan',
        'alamat' => 'Dusun Tiripan RT 04/RW 02, Berbek, Nganjuk',
        'livestock_items' => [
            ['type' => 'Bebek / Itik', 'custom_type' => '', 'count' => 200],
            ['type' => 'Kambing / Domba', 'custom_type' => '', 'count' => 25],
            ['type' => 'Lainnya', 'custom_type' => 'Entok', 'count' => 40],
        ],
    ]);

    $updateResp->assertRedirect(route('profile.edit'));
    $updateResp->assertSessionHas('success');

    $fresh = $peternak->fresh(['peternakProfile']);
    expect($fresh->name)->toBe('Randy Zidan Pratama');
    expect($fresh->alamat)->toBe('Dusun Tiripan RT 04/RW 02, Berbek, Nganjuk');
    expect($fresh->peternakProfile->farm_name)->toBe('Peternakan Berkah Tiripan Baru');
    expect($fresh->peternakProfile->verification_status)->toBe('verified');
    expect($fresh->nik)->toBe('3578052209800026');
    expect($fresh->peternakProfile->nik)->toBe('3578052209800026');

    $rawUserNik = DB::table('users')->where('id', $fresh->id)->value('nik');
    $rawProfileNik = DB::table('peternak_profiles')->where('id', $fresh->peternakProfile->id)->value('nik');
    expect($rawUserNik)->not->toBe('3578052209800026');
    expect($rawProfileNik)->not->toBe('3578052209800026');
    expect(Crypt::decryptString($rawUserNik))->toBe('3578052209800026');
    expect(Crypt::decryptString($rawProfileNik))->toBe('3578052209800026');
    expect($fresh->livestock_count)->toBe(265);
    expect($fresh->livestock_type)->toBe('Bebek / Itik, Kambing / Domba, Entok');
    expect($fresh->livestock_commodities)->toBe([
        ['type' => 'Bebek / Itik', 'count' => 200],
        ['type' => 'Kambing / Domba', 'count' => 25],
        ['type' => 'Entok', 'count' => 40],
    ]);

    // Hapus subset of rows -> keep only Entok
    $this->actingAs($fresh)->put(route('profile.update'), [
        'name' => 'Randy Zidan Pratama',
        'email' => 'randy.profil@example.com',
        'livestock_items' => [
            ['type' => 'Lainnya', 'custom_type' => 'Entok', 'count' => 40],
        ],
    ])->assertRedirect(route('profile.edit'));

    $afterDeleteOne = $peternak->fresh();
    expect($afterDeleteOne->livestock_count)->toBe(40);
    expect($afterDeleteOne->livestock_type)->toBe('Entok');
    expect($afterDeleteOne->livestock_commodities)->toBe([
        ['type' => 'Entok', 'count' => 40],
    ]);

    // Hapus all remaining rows -> persists null cleanly
    $this->actingAs($afterDeleteOne)->put(route('profile.update'), [
        'name' => 'Randy Zidan Pratama',
        'email' => 'randy.profil@example.com',
    ])->assertRedirect(route('profile.edit'));

    $afterClear = $peternak->fresh();
    expect($afterClear->livestock_count)->toBeNull();
    expect($afterClear->livestock_type)->toBeNull();
    expect($afterClear->livestock_commodities)->toBeNull();
});

test('peternak profile livestock update validates custom type and non-negative counts', function () {
    $peternak = User::factory()->create(['role' => 'peternak']);

    $response = $this->actingAs($peternak)
        ->from(route('profile.edit'))
        ->put(route('profile.update'), [
            'name' => $peternak->name,
            'email' => $peternak->email,
            'livestock_items' => [
                ['type' => 'Lainnya', 'custom_type' => '', 'count' => -5],
            ],
        ]);

    $response->assertRedirect(route('profile.edit'));
    $response->assertSessionHasErrors([
        'livestock_items.0.custom_type',
        'livestock_items.0.count',
    ]);
});
