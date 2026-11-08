<?php

namespace App\Models;

use App\Enums\ConsentType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $user_id
 * @property int|null $child_profile_id
 * @property ConsentType $consent_type
 * @property string $document_version
 * @property Carbon $accepted_at
 * @property Carbon|null $withdrawn_at
 * @property string|null $ip_address
 */
#[Fillable(['user_id', 'child_profile_id', 'consent_type', 'document_version', 'accepted_at', 'withdrawn_at', 'ip_address'])]
class ConsentRecord extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'consent_type' => ConsentType::class,
            'accepted_at' => 'datetime',
            'withdrawn_at' => 'datetime',
        ];
    }

    /**
     * Record that the user accepted the given consent document.
     */
    public static function record(User $user, ConsentType $type, ?ChildProfile $child = null): self
    {
        return static::create([
            'user_id' => $user->id,
            'child_profile_id' => $child?->id,
            'consent_type' => $type,
            'document_version' => $type->documentVersion(),
            'accepted_at' => now(),
            'ip_address' => request()->ip(),
        ]);
    }

    /**
     * Get the user who gave consent.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
