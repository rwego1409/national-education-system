<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvidenceItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'type',
        'file_path',
        'mime_type',
        'file_size',
        'uploaded_by_user_id',
        'uploaded_at',
        'verified_by_user_id',
        'verified_at',
        'verification_status',
        'verification_notes',
        'lifecycle_status',
        'metadata',
    ];

    protected $casts = [
        'uploaded_at' => 'datetime',
        'verified_at' => 'datetime',
        'metadata' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by_user_id');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by_user_id');
    }

    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }

    public function verify(User $verifier, ?string $notes = null): void
    {
        $this->update([
            'verification_status' => 'verified',
            'verified_by_user_id' => $verifier->id,
            'verified_at' => now(),
            'verification_notes' => $notes,
        ]);
    }

    public function reject(User $rejector, string $reason): void
    {
        $this->update([
            'verification_status' => 'rejected',
            'verified_by_user_id' => $rejector->id,
            'verified_at' => now(),
            'verification_notes' => $reason,
        ]);
    }
}
