<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'nik',
        'birth_date',
        'kabupaten',
        'kecamatan',
        'desa',
        'alamat',
        'livestock_type',
        'livestock_count',
        'livestock_commodities',
        'ktp_path',
        'role',
        'is_active',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'birth_date' => 'date',
            'nik' => 'encrypted',
            'livestock_count' => 'integer',
            'livestock_commodities' => 'array',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPeternak(): bool
    {
        return $this->role === 'peternak';
    }

    public function isUmum(): bool
    {
        return $this->role === 'umum';
    }

    public function isDokterHewan(): bool
    {
        return $this->role === 'dokter_hewan';
    }

    public function hasRole(string|array ...$roles): bool
    {
        $flattened = [];
        foreach ($roles as $item) {
            if (is_array($item)) {
                $flattened = array_merge($flattened, $item);
            } else {
                $flattened[] = $item;
            }
        }

        return in_array($this->role, $flattened, true);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin' => 'Admin Dinas Peternakan Jatim',
            'peternak' => 'Peternak Milenial',
            'umum' => 'Masyarakat Umum',
            'dokter_hewan' => 'Dokter Hewan Dinas',
            default => ucfirst((string) $this->role),
        };
    }

    public function peternakProfile(): HasOne
    {
        return $this->hasOne(PeternakProfile::class);
    }

    public function veterinarianProfile(): HasOne
    {
        return $this->hasOne(Veterinarian::class);
    }

    public function animalHealthReports(): HasMany
    {
        return $this->hasMany(AnimalHealthReport::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function emergencyReports(): HasMany
    {
        return $this->hasMany(EmergencyReport::class);
    }

    public function assignedEmergencyReports(): HasMany
    {
        return $this->hasMany(EmergencyReport::class, 'assigned_officer_id');
    }

    public function livestock(): HasMany
    {
        return $this->hasMany(Livestock::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    public function trainingRegistrations(): HasMany
    {
        return $this->hasMany(TrainingRegistration::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function exhibitionRegistrations(): HasMany
    {
        return $this->hasMany(ExhibitionRegistration::class);
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function learningProgress(): HasMany
    {
        return $this->hasMany(UserLearningProgress::class);
    }

    /**
     * Standard livestock preset options shared across registration and profile editing.
     *
     * @return list<string>
     */
    public static function livestockPresetOptions(): array
    {
        return [
            'Sapi Potong',
            'Sapi Perah',
            'Ayam Broiler (Pedaging)',
            'Ayam Layer (Petelur)',
            'Kambing / Domba',
            'Bebek / Itik',
            'Burung Puyuh',
            'Kelinci',
            'Lainnya',
        ];
    }

    /**
     * Normalize multi-row livestock commodities into summary and array persistence columns.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array{
     *     livestock_type: ?string,
     *     livestock_count: ?int,
     *     livestock_commodities: ?array<int, array{type: string, count: int}>
     * }
     */
    public static function normalizeLivestockCommodities(array $items): array
    {
        $grouped = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $rawType = trim((string) ($item['type'] ?? ''));
            $customType = trim((string) ($item['custom_type'] ?? ''));
            $resolvedType = ($rawType === 'Lainnya' && $customType !== '') ? $customType : $rawType;

            if ($resolvedType === '') {
                continue;
            }

            $count = max(0, (int) ($item['count'] ?? 0));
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

        if ($grouped === []) {
            return [
                'livestock_type' => null,
                'livestock_count' => null,
                'livestock_commodities' => null,
            ];
        }

        $commodities = array_values($grouped);

        return [
            'livestock_type' => Str::limit(implode(', ', array_column($commodities, 'type')), 250, '...'),
            'livestock_count' => array_sum(array_column($commodities, 'count')),
            'livestock_commodities' => $commodities,
        ];
    }

    /**
     * Build form-ready livestock rows from structured commodities or legacy single fields.
     *
     * @return list<array{type: string, custom_type: string, count: int}>
     */
    public function livestockFormRows(): array
    {
        $source = is_array($this->livestock_commodities) && count($this->livestock_commodities) > 0
            ? $this->livestock_commodities
            : (filled($this->livestock_type) ? [['type' => $this->livestock_type, 'count' => $this->livestock_count ?? 0]] : []);

        $presets = array_values(array_filter(
            self::livestockPresetOptions(),
            fn (string $opt): bool => $opt !== 'Lainnya'
        ));

        $rows = [];
        foreach ($source as $item) {
            if (! is_array($item)) {
                continue;
            }

            $type = trim((string) ($item['type'] ?? ''));
            if ($type === '') {
                continue;
            }

            $isPreset = in_array($type, $presets, true);
            $rows[] = [
                'type' => $isPreset ? $type : 'Lainnya',
                'custom_type' => $isPreset ? '' : $type,
                'count' => max(0, (int) ($item['count'] ?? 0)),
            ];
        }

        return $rows;
    }
}
