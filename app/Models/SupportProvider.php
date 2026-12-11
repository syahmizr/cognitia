<?php

namespace App\Models;

use App\Enums\ProviderType;
use App\Enums\ProviderVerification;
use Carbon\CarbonInterface;
use Database\Factories\SupportProviderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A place or practitioner a family can contact for developmental support. Holds no
 * information about any user or child.
 *
 * @property int $id
 * @property int $support_source_id
 * @property string|null $external_ref
 * @property string $name
 * @property ProviderType $provider_type
 * @property string|null $facility_type_raw
 * @property string|null $address
 * @property string|null $postcode
 * @property string|null $district
 * @property string|null $state
 * @property string|null $phone
 * @property string|null $website
 * @property string|null $operating_hours
 * @property string|null $services_summary
 * @property float|null $latitude
 * @property float|null $longitude
 * @property ProviderVerification $verification_status
 * @property string|null $register_name
 * @property string|null $register_number
 * @property CarbonInterface|null $verified_at
 * @property int|null $verified_by_user_id
 * @property string|null $notes
 * @property bool $is_active
 * @property-read SupportSource $source
 */
#[Fillable(['support_source_id', 'external_ref', 'name', 'provider_type', 'facility_type_raw', 'address', 'postcode', 'district', 'state', 'phone', 'website', 'operating_hours', 'services_summary', 'latitude', 'longitude', 'verification_status', 'register_name', 'register_number', 'verified_at', 'verified_by_user_id', 'notes', 'is_active'])]
class SupportProvider extends Model
{
    /** @use HasFactory<SupportProviderFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'provider_type' => ProviderType::class,
            'verification_status' => ProviderVerification::class,
            'latitude' => 'float',
            'longitude' => 'float',
            'verified_at' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the source of this listing.
     *
     * @return BelongsTo<SupportSource, $this>
     */
    public function source(): BelongsTo
    {
        return $this->belongsTo(SupportSource::class, 'support_source_id');
    }

    /**
     * Get the services offered, each with its evidence.
     *
     * @return HasMany<SupportProviderService, $this>
     */
    public function services(): HasMany
    {
        return $this->hasMany(SupportProviderService::class);
    }

    /**
     * Get the correction reports families sent about this listing.
     *
     * @return HasMany<SupportProviderCorrection, $this>
     */
    public function corrections(): HasMany
    {
        return $this->hasMany(SupportProviderCorrection::class);
    }

    /**
     * Whether the listing is community or welfare support rather than healthcare.
     */
    public function isCommunity(): bool
    {
        return $this->provider_type->isCommunity();
    }

    /**
     * Get the administrator who last verified the listing.
     *
     * @return BelongsTo<User, $this>
     */
    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by_user_id');
    }

    /**
     * Scope the query to listings that are currently shown to families.
     *
     * @param  Builder<SupportProvider>  $query
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * The date families see as "last verified": the check date, or the dataset date.
     */
    public function lastVerifiedOn(): ?CarbonInterface
    {
        return $this->verified_at ?? $this->source->dataset_date;
    }
}
