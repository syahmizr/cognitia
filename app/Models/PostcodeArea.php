<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * The approximate centre of a postcode, derived from MoH facility coordinates.
 *
 * @property string $postcode
 * @property float $latitude
 * @property float $longitude
 * @property string|null $district
 * @property string|null $state
 * @property int $facility_count
 */
#[Fillable(['postcode', 'latitude', 'longitude', 'district', 'state', 'facility_count'])]
class PostcodeArea extends Model
{
    /**
     * The primary key is the postcode itself.
     *
     * @var string
     */
    protected $primaryKey = 'postcode';

    /**
     * The primary key is not auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The primary key type.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'facility_count' => 'integer',
        ];
    }
}
