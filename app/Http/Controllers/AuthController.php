<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Display the login page.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Handle an authentication attempt.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $targetRoute = match ($user->role) {
                'umum' => route('marketplace'),
                'dokter_hewan' => route('dokter-hewan.dashboard'),
                default => route('dashboard'),
            };

            return redirect()->intended($targetRoute)
                ->with('success', "Selamat datang kembali, {$user->name}!");
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
            ]);
    }

    /**
     * Display the registration page.
     */
    public function showRegisterForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $regions = Region::orderBy('name')->get();

        return view('auth.register', compact('regions'));
    }

    /**
     * Handle user registration.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'nik' => ['nullable', 'string', 'max:25'],
            'birth_date' => ['nullable', 'date'],
            'kabupaten' => ['nullable', 'string', 'max:255'],
            'kecamatan' => ['nullable', 'string', 'max:255'],
            'desa' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'livestock_type' => ['exclude_if:role,umum', 'nullable', 'string', 'max:100'],
            'livestock_count' => ['exclude_if:role,umum', 'nullable', 'numeric', 'min:0'],
            'livestock_items' => ['exclude_if:role,umum', 'nullable', 'array', 'min:1'],
            'livestock_items.*.type' => ['exclude_if:role,umum', 'required_with:livestock_items', 'string', 'max:100'],
            'livestock_items.*.custom_type' => ['exclude_if:role,umum', 'nullable', 'string', 'max:100'],
            'livestock_items.*.count' => ['exclude_if:role,umum', 'required_with:livestock_items', 'integer', 'min:0'],
            'ktp_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg', 'max:10240'],
            'role' => ['nullable', 'in:peternak,umum'],
            'terms' => ['nullable'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar dalam sistem.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'livestock_items.array' => 'Format daftar jenis ternak tidak valid.',
            'livestock_items.*.type.required_with' => 'Jenis ternak pada setiap baris wajib dipilih.',
            'livestock_items.*.type.max' => 'Nama jenis ternak maksimal 100 karakter.',
            'livestock_items.*.custom_type.max' => 'Nama jenis ternak lainnya maksimal 100 karakter.',
            'livestock_items.*.count.required_with' => 'Jumlah ternak pada setiap jenis wajib diisi.',
            'livestock_items.*.count.integer' => 'Jumlah ternak harus berupa angka bulat.',
            'livestock_items.*.count.min' => 'Jumlah ternak tidak boleh kurang dari 0.',
            'ktp_file.max' => 'Ukuran berkas KTP maksimal 10 MB.',
            'ktp_file.mimes' => 'Format berkas KTP harus jpeg, png, atau jpg.',
        ]);

        $role = $validated['role'] ?? 'peternak';
        $livestockData = $this->normalizeLivestockData($validated, $role);

        $ktpPath = null;
        if ($request->hasFile('ktp_file')) {
            $ktpPath = $request->file('ktp_file')->store('ktp_documents', 'public');
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'] ?? $request->input('phone') ?? null,
            'nik' => $validated['nik'] ?? null,
            'birth_date' => $validated['birth_date'] ?? null,
            'kabupaten' => $validated['kabupaten'] ?? null,
            'kecamatan' => $validated['kecamatan'] ?? null,
            'desa' => $validated['desa'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'livestock_type' => $livestockData['livestock_type'],
            'livestock_count' => $livestockData['livestock_count'],
            'livestock_commodities' => $livestockData['livestock_commodities'],
            'ktp_path' => $ktpPath,
            'role' => $role,
            'is_active' => true,
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $targetRoute = $user->isUmum() ? route('marketplace') : route('dashboard');

        return redirect($targetRoute)
            ->with('success', "Pendaftaran berhasil! Selamat datang di Peternak Milenial Jatim, {$user->name}.");
    }

    /**
     * Handle logging out.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    /**
     * Normalize single or multi-row livestock registration input for persistence.
     *
     * @param  array<string, mixed>  $validated
     * @return array{
     *     livestock_type: ?string,
     *     livestock_count: ?int,
     *     livestock_commodities: ?array<int, array{type: string, count: int}>
     * }
     */
    private function normalizeLivestockData(array $validated, string $role): array
    {
        if ($role === 'umum') {
            return [
                'livestock_type' => null,
                'livestock_count' => null,
                'livestock_commodities' => null,
            ];
        }

        if (! empty($validated['livestock_items']) && is_array($validated['livestock_items'])) {
            $grouped = [];

            foreach ($validated['livestock_items'] as $item) {
                $rawType = trim((string) ($item['type'] ?? ''));
                $customType = trim((string) ($item['custom_type'] ?? ''));
                $resolvedType = ($rawType === 'Lainnya' && $customType !== '') ? $customType : $rawType;

                if ($resolvedType === '') {
                    continue;
                }

                $count = (int) ($item['count'] ?? 0);
                $key = strtolower($resolvedType);

                if (isset($grouped[$key])) {
                    $grouped[$key]['count'] += $count;
                } else {
                    $grouped[$key] = [
                        'type' => $resolvedType,
                        'count' => $count,
                    ];
                }
            }

            if ($grouped !== []) {
                $commodities = array_values($grouped);
                $typeSummary = Str::limit(
                    implode(', ', array_column($commodities, 'type')),
                    250,
                    '...'
                );
                $totalCount = array_sum(array_column($commodities, 'count'));

                return [
                    'livestock_type' => $typeSummary,
                    'livestock_count' => $totalCount,
                    'livestock_commodities' => $commodities,
                ];
            }
        }

        $legacyType = isset($validated['livestock_type']) ? trim((string) $validated['livestock_type']) : null;
        $legacyCount = isset($validated['livestock_count']) ? (int) $validated['livestock_count'] : null;

        if ($legacyType !== null && $legacyType !== '') {
            return [
                'livestock_type' => $legacyType,
                'livestock_count' => $legacyCount,
                'livestock_commodities' => [
                    [
                        'type' => $legacyType,
                        'count' => $legacyCount ?? 0,
                    ],
                ],
            ];
        }

        return [
            'livestock_type' => null,
            'livestock_count' => $legacyCount,
            'livestock_commodities' => null,
        ];
    }
}
