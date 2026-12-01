<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_id',
        'user_id',
        'registration_code',
        'status',
        'registered_at',
        'notes',
        'requirement_document_path',
        'requirement_document_name',
        'nik',
        'farm_name',
        'phone_number',
    ];

    protected function casts(): array
    {
        return [
            'nik' => 'encrypted',
            'registered_at' => 'datetime',
        ];
    }

    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
