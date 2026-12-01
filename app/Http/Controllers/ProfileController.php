<?php

namespace App\Http\Controllers;

use App\Models\PeternakProfile;
use App\Models\Region;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Display the authenticated user's profile edit page.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $user->load('peternakProfile');

        $oldLivestock = old('livestock_items');
        $livestockRows = is_array($oldLivestock)
            ? array_values($oldLivestock)
            : ($request->session()->has('_old_input') ? [] : $user->livestockFormRows());

        return view('profile.edit', [
            'user' => $user,
            'ordersCount' => $user->orders()->count(),
            'regions' => Region::orderBy('name')->get(),
            'livestockOptions' => User::livestockPresetOptions(),
            'livestockRows' => $livestockRows,
        ]);
    }

    /**
     * Update the authenticated user's basic profile and contact details.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'alamat' => ['nullable', 'string', 'max:1000'],
        ];

        if ($user->isPeternak()) {
            $rules['nik'] = ['nullable', 'string', 'max:25'];
            $rules['farm_name'] = ['nullable', 'string', 'max:255'];
            $rules['kabupaten'] = ['nullable', 'string', 'max:255'];
            $rules['kecamatan'] = ['nullable', 'string', 'max:255'];
            $rules['desa'] = ['nullable', 'string', 'max:255'];
            $rules['livestock_items'] = ['nullable', 'array'];
            $rules['livestock_items.*.type'] = ['required', 'string', 'max:100'];
            $rules['livestock_items.*.custom_type'] = ['required_if:livestock_items.*.type,Lainnya', 'nullable', 'string', 'max:100'];
            $rules['livestock_items.*.count'] = ['required', 'integer', 'min:0'];
        }

        $validated = $request->validate($rules, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'phone_number.max' => 'Nomor telepon / WhatsApp maksimal 30 karakter.',
            'birth_date.date' => 'Format tanggal lahir tidak valid.',
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'alamat.max' => 'Alamat lengkap maksimal 1000 karakter.',
            'nik.max' => 'NIK maksimal 25 karakter.',
            'farm_name.max' => 'Nama usaha peternakan maksimal 255 karakter.',
            'livestock_items.*.type.required' => 'Jenis hewan ternak pada setiap baris wajib dipilih.',
            'livestock_items.*.type.max' => 'Nama hewan ternak maksimal 100 karakter.',
            'livestock_items.*.custom_type.required_if' => 'Nama hewan ternak lainnya wajib diisi.',
            'livestock_items.*.custom_type.max' => 'Nama hewan ternak lainnya maksimal 100 karakter.',
            'livestock_items.*.count.required' => 'Jumlah hewan ternak wajib diisi.',
            'livestock_items.*.count.integer' => 'Jumlah hewan ternak harus berupa angka bulat.',
            'livestock_items.*.count.min' => 'Jumlah hewan ternak tidak boleh kurang dari 0.',
        ]);

        $phoneNumber = isset($validated['phone_number']) ? trim((string) $validated['phone_number']) : '';
        $alamat = isset($validated['alamat']) ? trim((string) $validated['alamat']) : '';

        $userData = [
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone_number' => $phoneNumber !== '' ? $phoneNumber : null,
            'birth_date' => $validated['birth_date'] ?? null,
            'alamat' => $alamat !== '' ? $alamat : null,
        ];

        if ($user->isPeternak()) {
            $nik = isset($validated['nik']) ? trim((string) $validated['nik']) : '';
            $kabupaten = isset($validated['kabupaten']) ? trim((string) $validated['kabupaten']) : '';
            $kecamatan = isset($validated['kecamatan']) ? trim((string) $validated['kecamatan']) : '';
            $desa = isset($validated['desa']) ? trim((string) $validated['desa']) : '';
            $livestockData = User::normalizeLivestockCommodities($validated['livestock_items'] ?? []);

            $userData['nik'] = $nik !== '' ? $nik : null;
            $userData['kabupaten'] = $kabupaten !== '' ? $kabupaten : null;
            $userData['kecamatan'] = $kecamatan !== '' ? $kecamatan : null;
            $userData['desa'] = $desa !== '' ? $desa : null;
            $userData['livestock_type'] = $livestockData['livestock_type'];
            $userData['livestock_count'] = $livestockData['livestock_count'];
            $userData['livestock_commodities'] = $livestockData['livestock_commodities'];
        }

        $user->update($userData);

        if ($user->isPeternak()) {
            $farmName = isset($validated['farm_name']) ? trim((string) $validated['farm_name']) : '';
            $existingProfile = $user->peternakProfile;

            if ($existingProfile) {
                $existingProfile->update([
                    'farm_name' => $farmName !== '' ? $farmName : $existingProfile->farm_name,
                    'nik' => $request->has('nik') ? ($userData['nik'] ?? null) : $existingProfile->nik,
                    'address' => $alamat !== '' ? $alamat : $existingProfile->address,
                ]);
            } elseif ($farmName !== '') {
                PeternakProfile::create([
                    'user_id' => $user->id,
                    'farm_name' => $farmName,
                    'nik' => $userData['nik'] ?? null,
                    'address' => $alamat !== '' ? $alamat : null,
                    'verification_status' => 'pending',
                ]);
            }
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Profil akun Anda berhasil diperbarui.');
    }

    /**
     * Update the authenticated user's password after verifying the current password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.different' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('profile.edit')
            ->with('success', 'Kata sandi akun berhasil diperbarui.');
    }
}
