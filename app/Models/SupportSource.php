<?php

namespace App\Models;

use App\Enums\SourcePermission;
use Carbon\CarbonInterface;
use Database\Factories\SupportSourceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A place listings come from (the MoH dataset, an official register, a professional
 * directory), and what Cognitia is allowed to do with it.
 *
 * @property int $id
 * @property string $key
 * @property string $name
 * @property string|null $url
 * @property string|null $description
 * @property string|null $licence_note
 * @property SourcePermission $permission_status
 * @property string|null $permission_reference
 * @property bool $is_register
 * @property CarbonInterface|null $dataset_date
 * @property CarbonInterface|null $last_imported_at
 */
#[Fillable(['key', 'name', 'url', 'description', 'licence_note', 'permission_status', 'permission_reference', 'is_register', 'dataset_date', 'last_imported_at'])]
class SupportSource extends Model
{
    /** @use HasFactory<SupportSourceFactory> */
    use HasFactory;

    /**
     * The key of the Ministry of Health facility dataset.
     */
    public const MOH = 'moh-facilities';

    /**
     * The key used for listings an administrator adds by hand.
     */
    public const CURATED = 'cognitia-curated';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'permission_status' => SourcePermission::class,
            'is_register' => 'boolean',
            'dataset_date' => 'date',
            'last_imported_at' => 'datetime',
        ];
    }

    /**
     * Get the listings from this source.
     *
     * @return HasMany<SupportProvider, $this>
     */
    public function providers(): HasMany
    {
        return $this->hasMany(SupportProvider::class);
    }
}
