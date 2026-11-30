@extends('layouts.app')

@section('title', 'Edit Profil Akun — Peternak Milenial')

@section('content')
<div class="space-y-6 lg:space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-200 dark:border-gray-700">
        <div>
            <div class="flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-gray-400 mb-1.5">
                <a href="{{ route('dashboard') }}" class="hover:text-primary-700 dark:hover:text-primary-400 transition">Dashboard</a>
                <span>/</span>
                <span class="text-slate-800 dark:text-gray-200 font-semibold">Edit Profil</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 dark:text-white">
                Profil &amp; Pengaturan Akun
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-gray-400 mt-1">
                Perbarui informasi kontak, alamat pengiriman, dan keamanan kata sandi akun Anda.
            </p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-slate-700 dark:text-gray-200 bg-white dark:bg-gray-800 border border-slate-200 dark:border-gray-700 hover:bg-slate-50 dark:hover:bg-gray-750 rounded-xl shadow-2xs transition">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali ke Dashboard</span>
            </a>
        </div>
    </div>

    <!-- User Summary Banner -->
    <div class="bg-white dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl p-5 sm:p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-5">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-linear-to-br from-primary-700 to-blue-600 text-white flex items-center justify-center font-bold text-lg sm:text-xl shadow-sm shrink-0">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white truncate">
                        {{ $user->name }}
                    </h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-primary-50 text-primary-700 border border-primary-200 dark:bg-primary-950/50 dark:text-primary-300 dark:border-primary-800">
                        {{ $user->role_label }}
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-gray-400 truncate mt-0.5">
                    {{ $user->email }}
                </p>
                <div class="flex flex-wrap items-center gap-3 mt-2 text-[11px] text-slate-500 dark:text-gray-400">
                    <span class="inline-flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H3.623a2.25 2.25 0 00-2.25 2.25z" />
                        </svg>
                        {{ $user->phone_number ?: 'No. WhatsApp belum diisi' }}
                    </span>
                    <span class="text-slate-300 dark:text-gray-600">&bull;</span>
                    <span>Terdaftar sejak {{ $user->created_at?->format('d M Y') ?? '-' }}</span>
                </div>
            </div>
        </div>

        @if($user->isUmum())
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('marketplace') }}" class="px-3.5 py-2 bg-primary-50 hover:bg-primary-100 text-primary-700 border border-primary-200 dark:bg-primary-950/50 dark:border-primary-800 dark:text-primary-300 rounded-xl text-xs font-semibold transition">
                    Katalog Belanja
                </a>
                <a href="{{ route('pesanan') }}" class="px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/50 dark:border-emerald-800 dark:text-emerald-300 rounded-xl text-xs font-semibold transition">
                    Pesanan Saya ({{ $ordersCount }})
                </a>
            </div>
        @elseif($user->isPeternak())
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ url('/marketplace#toko') }}" class="px-3.5 py-2 bg-primary-50 hover:bg-primary-100 text-primary-700 border border-primary-200 dark:bg-primary-950/50 dark:border-primary-800 dark:text-primary-300 rounded-xl text-xs font-semibold transition">
                    Kelola Produk Saya
                </a>
                <a href="{{ url('/pelatihan#sertifikat') }}" class="px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/50 dark:border-emerald-800 dark:text-emerald-300 rounded-xl text-xs font-semibold transition">
                    Sertifikat Digital
                </a>
            </div>
        @endif
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column: Edit Profile Details -->
        <div class="lg:col-span-7 bg-white dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl shadow-xs overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-100 dark:border-gray-700 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-primary-50 dark:bg-primary-950/60 text-primary-700 dark:text-primary-300 flex items-center justify-center shrink-0">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white">
                        {{ $user->isPeternak() ? 'Informasi Diri & Profil Usaha Peternak' : 'Informasi Pribadi & Domisili' }}
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-gray-400">
                        {{ $user->isPeternak() ? 'Data ini tampil pada profil toko peternak dan digunakan untuk koordinasi pendampingan Dinas.' : 'Data ini digunakan untuk identitas akun dan pengiriman pesanan marketplace.' }}
                    </p>
                </div>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" class="p-5 sm:p-6 space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="profile-name" class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-1.5">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="profile-name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            required
                            placeholder="Nama lengkap Anda"
                            class="w-full rounded-xl border {{ $errors->has('name') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 dark:border-gray-600 focus:border-primary-600 focus:ring-primary-500/20' }} bg-slate-50/70 dark:bg-gray-700 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-gray-800 focus:ring-2 transition"
                        >
                        @error('name')
                            <p class="text-[11px] text-rose-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="profile-email" class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-1.5">
                            Alamat Email <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="email"
                            id="profile-email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            placeholder="email@contoh.com"
                            class="w-full rounded-xl border {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 dark:border-gray-600 focus:border-primary-600 focus:ring-primary-500/20' }} bg-slate-50/70 dark:bg-gray-700 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-gray-800 focus:ring-2 transition"
                        >
                        @error('email')
                            <p class="text-[11px] text-rose-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="profile-phone" class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-1.5">
                            No. Telepon / WhatsApp
                        </label>
                        <input
                            type="text"
                            id="profile-phone"
                            name="phone_number"
                            value="{{ old('phone_number', $user->phone_number) }}"
                            placeholder="08xxxxxxxxxx"
                            class="w-full rounded-xl border {{ $errors->has('phone_number') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 dark:border-gray-600 focus:border-primary-600 focus:ring-primary-500/20' }} bg-slate-50/70 dark:bg-gray-700 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-gray-800 focus:ring-2 transition"
                        >
                        @error('phone_number')
                            <p class="text-[11px] text-rose-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="profile-birth-date" class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-1.5">
                            Tanggal Lahir
                        </label>
                        <input
                            type="date"
                            id="profile-birth-date"
                            name="birth_date"
                            value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}"
                            max="{{ now()->format('Y-m-d') }}"
                            class="w-full rounded-xl border {{ $errors->has('birth_date') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 dark:border-gray-600 focus:border-primary-600 focus:ring-primary-500/20' }} bg-slate-50/70 dark:bg-gray-700 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-gray-800 focus:ring-2 transition"
                        >
                        @error('birth_date')
                            <p class="text-[11px] text-rose-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="profile-alamat" class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-1.5">
                            {{ $user->isPeternak() ? 'Alamat Lengkap Usaha / Domisili' : 'Alamat Lengkap Pengiriman / Domisili' }}
                        </label>
                        <textarea
                            id="profile-alamat"
                            name="alamat"
                            rows="3"
                            placeholder="Nama jalan, nomor rumah, RT/RW, desa/kelurahan, kecamatan, dan kabupaten/kota"
                            class="w-full rounded-xl border {{ $errors->has('alamat') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 dark:border-gray-600 focus:border-primary-600 focus:ring-primary-500/20' }} bg-slate-50/70 dark:bg-gray-700 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-gray-800 focus:ring-2 leading-relaxed transition"
                        >{{ old('alamat', $user->alamat) }}</textarea>
                        @if($user->isUmum())
                            <p class="text-[11px] text-slate-400 dark:text-gray-400 mt-1">
                                Alamat ini otomatis diisikan saat Anda melakukan pemesanan komoditas di Marketplace.
                            </p>
                        @endif
                        @error('alamat')
                            <p class="text-[11px] text-rose-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    @if($user->isPeternak())
                        <div class="sm:col-span-2 pt-3 border-t border-slate-100 dark:border-gray-700">
                            <span class="text-xs font-bold text-slate-800 dark:text-gray-200 block mb-3">Profil Usaha Peternakan</span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="profile-farm-name" class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-1.5">
                                        Nama Usaha / Kelompok Ternak
                                    </label>
                                    <input
                                        type="text"
                                        id="profile-farm-name"
                                        name="farm_name"
                                        value="{{ old('farm_name', $user->peternakProfile?->farm_name) }}"
                                        placeholder="cth: Peternakan Berkah Tiripan"
                                        class="w-full rounded-xl border {{ $errors->has('farm_name') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 dark:border-gray-600 focus:border-primary-600 focus:ring-primary-500/20' }} bg-slate-50/70 dark:bg-gray-700 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-gray-800 focus:ring-2 transition"
                                    >
                                    @error('farm_name')
                                        <p class="text-[11px] text-rose-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="profile-nik" class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-1.5">
                                        NIK
                                    </label>
                                    <input
                                        type="text"
                                        id="profile-nik"
                                        name="nik"
                                        maxlength="16"
                                        value="{{ old('nik', $user->nik) }}"
                                        placeholder="16 digit NIK"
                                        class="w-full rounded-xl border {{ $errors->has('nik') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 dark:border-gray-600 focus:border-primary-600 focus:ring-primary-500/20' }} bg-slate-50/70 dark:bg-gray-700 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-gray-800 focus:ring-2 transition"
                                    >
                                    @error('nik')
                                        <p class="text-[11px] text-rose-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="profile-kabupaten" class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-1.5">
                                        Kabupaten / Kota
                                    </label>
                                    <input
                                        type="text"
                                        id="profile-kabupaten"
                                        name="kabupaten"
                                        list="profile-kabupaten-list"
                                        value="{{ old('kabupaten', $user->kabupaten) }}"
                                        placeholder="Kabupaten / Kota"
                                        class="w-full rounded-xl border border-slate-200 dark:border-gray-600 bg-slate-50/70 dark:bg-gray-700 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-gray-800 focus:border-primary-600 focus:ring-2 focus:ring-primary-500/20 transition"
                                    >
                                    <datalist id="profile-kabupaten-list">
                                        @foreach($regions as $region)
                                            <option value="{{ $region->name }}"></option>
                                        @endforeach
                                    </datalist>
                                </div>

                                <div>
                                    <label for="profile-kecamatan" class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-1.5">
                                        Kecamatan
                                    </label>
                                    <input
                                        type="text"
                                        id="profile-kecamatan"
                                        name="kecamatan"
                                        value="{{ old('kecamatan', $user->kecamatan) }}"
                                        placeholder="Kecamatan"
                                        class="w-full rounded-xl border border-slate-200 dark:border-gray-600 bg-slate-50/70 dark:bg-gray-700 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-gray-800 focus:border-primary-600 focus:ring-2 focus:ring-primary-500/20 transition"
                                    >
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="profile-desa" class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-1.5">
                                        Desa / Kelurahan
                                    </label>
                                    <input
                                        type="text"
                                        id="profile-desa"
                                        name="desa"
                                        value="{{ old('desa', $user->desa) }}"
                                        placeholder="Desa / Kelurahan"
                                        class="w-full rounded-xl border border-slate-200 dark:border-gray-600 bg-slate-50/70 dark:bg-gray-700 px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-gray-800 focus:border-primary-600 focus:ring-2 focus:ring-primary-500/20 transition"
                                    >
                                </div>
                            </div>
                        </div>

                        <!-- Hewan Ternak & Populasi (Tambah, Update, Hapus) -->
                        @php
                            $initialLivestockTotal = collect($livestockRows)->sum(fn ($row) => max(0, (int) ($row['count'] ?? 0)));
                        @endphp
                        <div class="sm:col-span-2 pt-3 border-t border-slate-100 dark:border-gray-700 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-bold text-slate-800 dark:text-gray-200">Hewan Ternak &amp; Jumlahnya</span>
                                    <span id="profile-livestock-summary" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200 dark:bg-amber-950/50 dark:text-amber-300 dark:border-amber-800">
                                        {{ count($livestockRows) }} Jenis &bull; {{ number_format($initialLivestockTotal, 0, ',', '.') }} Ekor
                                    </span>
                                </div>
                                <button
                                    type="button"
                                    onclick="addProfileLivestockRow()"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-primary-50 hover:bg-primary-100 text-primary-700 border border-primary-200 dark:bg-primary-950/60 dark:hover:bg-primary-900/60 dark:text-primary-300 dark:border-primary-800 text-xs font-bold transition cursor-pointer"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                    </svg>
                                    <span>Tambah Hewan Ternak</span>
                                </button>
                            </div>

                            <div id="profile-livestock-rows" class="space-y-2.5">
                                @foreach($livestockRows as $idx => $row)
                                    @php
                                        $rowType = (string) ($row['type'] ?? '');
                                        $rowCustom = (string) ($row['custom_type'] ?? '');
                                        $rowCount = $row['count'] ?? '';
                                        $isRowOther = ($rowType === 'Lainnya');
                                    @endphp
                                    <div class="profile-livestock-row bg-slate-50/70 dark:bg-gray-750 border border-slate-200 dark:border-gray-600 rounded-xl p-3.5 space-y-2.5 transition">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="profile-livestock-label inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-white dark:bg-gray-700 text-slate-700 dark:text-gray-200 border border-slate-200 dark:border-gray-600">
                                                Ternak #{{ $loop->iteration }}
                                            </span>
                                            <button
                                                type="button"
                                                onclick="removeProfileLivestockRow(this)"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 dark:bg-rose-950/50 dark:border-rose-800 dark:text-rose-300 text-[11px] font-semibold transition cursor-pointer"
                                                title="Hapus hewan ternak ini"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                </svg>
                                                <span>Hapus</span>
                                            </button>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                            <div class="sm:col-span-7">
                                                <label for="profile_livestock_type_{{ $idx }}" class="profile-livestock-type-label block text-[11px] font-semibold text-slate-600 dark:text-gray-300 mb-1">
                                                    Jenis Hewan Ternak <span class="text-rose-500">*</span>
                                                </label>
                                                <select
                                                    id="profile_livestock_type_{{ $idx }}"
                                                    name="livestock_items[{{ $idx }}][type]"
                                                    onchange="handleProfileLivestockTypeChange(this)"
                                                    required
                                                    class="profile-livestock-type-select w-full rounded-xl border border-slate-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-xs sm:text-sm text-slate-900 dark:text-white focus:border-primary-600 focus:ring-2 focus:ring-primary-500/20 transition cursor-pointer"
                                                >
                                                    <option value="" disabled {{ $rowType !== '' ? '' : 'selected' }}>Pilih Hewan Ternak...</option>
                                                    @foreach($livestockOptions as $opt)
                                                        <option value="{{ $opt }}" {{ $rowType === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                                    @endforeach
                                                </select>
                                                <div class="profile-livestock-custom-wrap mt-2 {{ $isRowOther ? '' : 'hidden' }}">
                                                    <input
                                                        type="text"
                                                        id="profile_livestock_custom_{{ $idx }}"
                                                        name="livestock_items[{{ $idx }}][custom_type]"
                                                        value="{{ $rowCustom }}"
                                                        {{ $isRowOther ? 'required' : 'disabled' }}
                                                        placeholder="Sebutkan jenis ternak (mis. Entok, Kuda)..."
                                                        class="profile-livestock-custom-input w-full rounded-xl border border-slate-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-xs sm:text-sm text-slate-900 dark:text-white focus:border-primary-600 focus:ring-2 focus:ring-primary-500/20 transition"
                                                    >
                                                </div>
                                            </div>

                                            <div class="sm:col-span-5">
                                                <label for="profile_livestock_count_{{ $idx }}" class="profile-livestock-count-label block text-[11px] font-semibold text-slate-600 dark:text-gray-300 mb-1">
                                                    Jumlah <span class="text-rose-500">*</span>
                                                </label>
                                                <div class="relative">
                                                    <input
                                                        type="number"
                                                        min="0"
                                                        id="profile_livestock_count_{{ $idx }}"
                                                        name="livestock_items[{{ $idx }}][count]"
                                                        value="{{ $rowCount }}"
                                                        oninput="updateProfileLivestockSummary()"
                                                        required
                                                        placeholder="0"
                                                        class="profile-livestock-count-input w-full rounded-xl border border-slate-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 pr-12 text-xs sm:text-sm text-slate-900 dark:text-white focus:border-primary-600 focus:ring-2 focus:ring-primary-500/20 transition"
                                                    >
                                                    <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-[11px] font-semibold text-slate-400 pointer-events-none">
                                                        Ekor
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div id="profile-livestock-empty" class="{{ count($livestockRows) > 0 ? 'hidden' : '' }} rounded-xl border border-dashed border-slate-300 dark:border-gray-600 bg-slate-50/50 dark:bg-gray-800/50 px-4 py-5 text-center text-xs text-slate-500 dark:text-gray-400">
                                Belum ada data hewan ternak. Klik tombol <strong>+ Tambah Hewan Ternak</strong> untuk menambahkan, lalu simpan perubahan profil.
                            </div>

                            <template id="profile-livestock-row-template">
                                <div class="profile-livestock-row bg-slate-50/70 dark:bg-gray-750 border border-slate-200 dark:border-gray-600 rounded-xl p-3.5 space-y-2.5 transition">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="profile-livestock-label inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-white dark:bg-gray-700 text-slate-700 dark:text-gray-200 border border-slate-200 dark:border-gray-600">
                                            Ternak #1
                                        </span>
                                        <button
                                            type="button"
                                            onclick="removeProfileLivestockRow(this)"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 dark:bg-rose-950/50 dark:border-rose-800 dark:text-rose-300 text-[11px] font-semibold transition cursor-pointer"
                                            title="Hapus hewan ternak ini"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                        <div class="sm:col-span-7">
                                            <label class="profile-livestock-type-label block text-[11px] font-semibold text-slate-600 dark:text-gray-300 mb-1">
                                                Jenis Hewan Ternak <span class="text-rose-500">*</span>
                                            </label>
                                            <select
                                                onchange="handleProfileLivestockTypeChange(this)"
                                                required
                                                class="profile-livestock-type-select w-full rounded-xl border border-slate-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-xs sm:text-sm text-slate-900 dark:text-white focus:border-primary-600 focus:ring-2 focus:ring-primary-500/20 transition cursor-pointer"
                                            >
                                                <option value="" disabled selected>Pilih Hewan Ternak...</option>
                                                @foreach($livestockOptions as $opt)
                                                    <option value="{{ $opt }}">{{ $opt }}</option>
                                                @endforeach
                                            </select>
                                            <div class="profile-livestock-custom-wrap mt-2 hidden">
                                                <input
                                                    type="text"
                                                    disabled
                                                    placeholder="Sebutkan jenis ternak (mis. Entok, Kuda)..."
                                                    class="profile-livestock-custom-input w-full rounded-xl border border-slate-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-xs sm:text-sm text-slate-900 dark:text-white focus:border-primary-600 focus:ring-2 focus:ring-primary-500/20 transition"
                                                >
                                            </div>
                                        </div>

                                        <div class="sm:col-span-5">
                                            <label class="profile-livestock-count-label block text-[11px] font-semibold text-slate-600 dark:text-gray-300 mb-1">
                                                Jumlah <span class="text-rose-500">*</span>
                                            </label>
                                            <div class="relative">
                                                <input
                                                    type="number"
                                                    min="0"
                                                    oninput="updateProfileLivestockSummary()"
                                                    required
                                                    placeholder="0"
                                                    class="profile-livestock-count-input w-full rounded-xl border border-slate-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 pr-12 text-xs sm:text-sm text-slate-900 dark:text-white focus:border-primary-600 focus:ring-2 focus:ring-primary-500/20 transition"
                                                >
                                                <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-[11px] font-semibold text-slate-400 pointer-events-none">
                                                    Ekor
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    @endif
                </div>

                <div class="pt-3 border-t border-slate-100 dark:border-gray-700 flex items-center justify-end gap-2.5">
                    <button type="submit" class="px-5 py-2.5 bg-primary-700 hover:bg-primary-800 text-white text-xs sm:text-sm font-bold rounded-xl shadow-xs transition cursor-pointer inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        <span>Simpan Perubahan Profil</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Right Column: Security / Change Password + Quick Info -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl shadow-xs overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-slate-100 dark:border-gray-700 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-300 flex items-center justify-center shrink-0">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white">Ubah Kata Sandi</h3>
                        <p class="text-xs text-slate-500 dark:text-gray-400">Gunakan minimal 6 karakter untuk menjaga keamanan akun.</p>
                    </div>
                </div>

                <form action="{{ route('profile.password.update') }}" method="POST" class="p-5 sm:p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current-password" class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-1.5">
                            Kata Sandi Saat Ini <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input
                                type="password"
                                id="current-password"
                                name="current_password"
                                required
                                placeholder="Masukkan kata sandi saat ini"
                                class="w-full rounded-xl border {{ $errors->has('current_password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 dark:border-gray-600 focus:border-primary-600 focus:ring-primary-500/20' }} bg-slate-50/70 dark:bg-gray-700 px-3.5 py-2.5 pr-10 text-xs sm:text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-gray-800 focus:ring-2 transition"
                            >
                            <button type="button" onclick="toggleProfilePassword('current-password')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-gray-200 cursor-pointer" aria-label="Tampilkan atau sembunyikan kata sandi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="text-[11px] text-rose-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new-password" class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-1.5">
                            Kata Sandi Baru <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input
                                type="password"
                                id="new-password"
                                name="password"
                                required
                                minlength="6"
                                placeholder="Minimal 6 karakter"
                                class="w-full rounded-xl border {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 dark:border-gray-600 focus:border-primary-600 focus:ring-primary-500/20' }} bg-slate-50/70 dark:bg-gray-700 px-3.5 py-2.5 pr-10 text-xs sm:text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-gray-800 focus:ring-2 transition"
                            >
                            <button type="button" onclick="toggleProfilePassword('new-password')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-gray-200 cursor-pointer" aria-label="Tampilkan atau sembunyikan kata sandi baru">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-[11px] text-rose-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new-password-confirmation" class="block text-xs font-semibold text-slate-700 dark:text-gray-300 mb-1.5">
                            Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input
                                type="password"
                                id="new-password-confirmation"
                                name="password_confirmation"
                                required
                                minlength="6"
                                placeholder="Ulangi kata sandi baru"
                                class="w-full rounded-xl border border-slate-200 dark:border-gray-600 bg-slate-50/70 dark:bg-gray-700 px-3.5 py-2.5 pr-10 text-xs sm:text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-gray-800 focus:border-primary-600 focus:ring-2 focus:ring-primary-500/20 transition"
                            >
                            <button type="button" onclick="toggleProfilePassword('new-password-confirmation')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-gray-200 cursor-pointer" aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi baru">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 dark:border-gray-700 flex items-center justify-end">
                        <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 dark:bg-primary-700 dark:hover:bg-primary-800 text-white text-xs sm:text-sm font-bold rounded-xl shadow-xs transition cursor-pointer inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                            </svg>
                            <span>Perbarui Kata Sandi</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleProfilePassword(inputId) {
        const input = document.getElementById(inputId);
        if (!input) {
            return;
        }
        input.type = input.type === 'password' ? 'text' : 'password';
    }

    function syncProfileLivestockOptionLocks() {
        const selects = Array.from(document.querySelectorAll('#profile-livestock-rows .profile-livestock-type-select'));
        const chosenValues = selects
            .map((sel) => sel.value)
            .filter((val) => val !== '' && val !== 'Lainnya');

        selects.forEach((sel) => {
            const currentVal = sel.value;
            Array.from(sel.options).forEach((opt) => {
                if (opt.value === '' || opt.value === 'Lainnya') {
                    return;
                }
                opt.disabled = chosenValues.includes(opt.value) && opt.value !== currentVal;
            });
        });
    }

    function updateProfileLivestockSummary() {
        const rows = document.querySelectorAll('#profile-livestock-rows .profile-livestock-row');
        const summary = document.getElementById('profile-livestock-summary');
        let total = 0;

        rows.forEach((row) => {
            const countVal = parseInt(row.querySelector('.profile-livestock-count-input')?.value || '0', 10);
            if (!Number.isNaN(countVal) && countVal > 0) {
                total += countVal;
            }
        });

        if (summary) {
            summary.textContent = `${rows.length} Jenis • ${total.toLocaleString('id-ID')} Ekor`;
        }
    }

    function reindexProfileLivestockRows() {
        const container = document.getElementById('profile-livestock-rows');
        const emptyBox = document.getElementById('profile-livestock-empty');
        if (!container) {
            return;
        }

        const rows = container.querySelectorAll('.profile-livestock-row');
        if (emptyBox) {
            emptyBox.classList.toggle('hidden', rows.length > 0);
        }

        rows.forEach((row, index) => {
            const labelBadge = row.querySelector('.profile-livestock-label');
            if (labelBadge) {
                labelBadge.textContent = `Ternak #${index + 1}`;
            }

            const typeLabel = row.querySelector('.profile-livestock-type-label');
            const typeSelect = row.querySelector('.profile-livestock-type-select');
            if (typeSelect) {
                typeSelect.id = `profile_livestock_type_${index}`;
                typeSelect.name = `livestock_items[${index}][type]`;
            }
            if (typeLabel) {
                typeLabel.setAttribute('for', `profile_livestock_type_${index}`);
            }

            const customWrap = row.querySelector('.profile-livestock-custom-wrap');
            const customInput = row.querySelector('.profile-livestock-custom-input');
            const isOther = typeSelect && typeSelect.value === 'Lainnya';
            if (customWrap) {
                customWrap.classList.toggle('hidden', !isOther);
            }
            if (customInput) {
                customInput.id = `profile_livestock_custom_${index}`;
                customInput.name = `livestock_items[${index}][custom_type]`;
                customInput.disabled = !isOther;
                if (isOther) {
                    customInput.setAttribute('required', 'required');
                } else {
                    customInput.removeAttribute('required');
                }
            }

            const countLabel = row.querySelector('.profile-livestock-count-label');
            const countInput = row.querySelector('.profile-livestock-count-input');
            if (countInput) {
                countInput.id = `profile_livestock_count_${index}`;
                countInput.name = `livestock_items[${index}][count]`;
            }
            if (countLabel) {
                countLabel.setAttribute('for', `profile_livestock_count_${index}`);
            }
        });

        syncProfileLivestockOptionLocks();
        updateProfileLivestockSummary();
    }

    function handleProfileLivestockTypeChange(selectEl) {
        const row = selectEl.closest('.profile-livestock-row');
        const customInput = row?.querySelector('.profile-livestock-custom-input');
        const isOther = selectEl.value === 'Lainnya';

        if (!isOther && customInput) {
            customInput.value = '';
        }

        reindexProfileLivestockRows();

        if (isOther && customInput) {
            customInput.focus();
        }
    }

    function addProfileLivestockRow() {
        const container = document.getElementById('profile-livestock-rows');
        const template = document.getElementById('profile-livestock-row-template');
        if (!container || !template) {
            return;
        }

        const fragment = template.content.cloneNode(true);
        container.appendChild(fragment);
        reindexProfileLivestockRows();

        const lastSelect = container.querySelector('.profile-livestock-row:last-child .profile-livestock-type-select');
        lastSelect?.focus();
    }

    function removeProfileLivestockRow(buttonEl) {
        const row = buttonEl.closest('.profile-livestock-row');
        if (!row) {
            return;
        }
        row.remove();
        reindexProfileLivestockRows();
    }

    document.addEventListener('DOMContentLoaded', () => {
        reindexProfileLivestockRows();
    });
</script>
@endpush
