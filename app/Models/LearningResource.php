<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Enums\ResourceCategory;
use App\Models\Concerns\HasLocalizedText;
use Carbon\CarbonInterface;
use Database\Factories\LearningResourceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A link to a trusted external resource for parents. Cognitia describes it in its own words
 * and links to the publisher; the resource itself is never copied.
 *
 * @property int $id
 * @property string|null $collection
 * @property ResourceCategory $category
 * @property array<string, string> $title
 * @property array<string, string> $description
 * @property array<string, string>|null $audience
 * @property string $publisher
 * @property string $url
 * @property string $language
 * @property CarbonInterface|null $published_on
 * @property CarbonInterface $verified_on
 * @property string|null $licence_note
 * @property ContentStatus $status
 * @property int $sort_order
 * @property int|null $updated_by_user_id
 */
#[Fillable(['collection', 'category', 'title', 'description', 'audience', 'publisher', 'url', 'language', 'published_on', 'verified_on', 'licence_note', 'status', 'sort_order', 'updated_by_user_id'])]
class LearningResource extends Model
{
    /** @use HasFactory<LearningResourceFactory> */
    use HasFactory;

    use HasLocalizedText;

    /**
     * The collection shown on the "Learn how to support your child" page.
     */
    public const CAREGIVER_SKILLS = 'caregiver-skills';

    /**
     * The collection of child-development resources shown with the milestones.
     */
    public const CHILD_DEVELOPMENT = 'child-development';

    /**
     * Languages a resource can be in.
     *
     * @var array<string, string>
     */
    public const LANGUAGES = ['en' => 'English', 'ms' => 'Bahasa Melayu', 'en,ms' => 'English, Bahasa Melayu'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => ResourceCategory::class,
            'status' => ContentStatus::class,
            'title' => 'array',
            'description' => 'array',
            'audience' => 'array',
            'published_on' => 'date',
            'verified_on' => 'date',
        ];
    }

    /**
     * Scope the query to resources shown to families, in their set order.
     *
     * @param  Builder<LearningResource>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('status', ContentStatus::Published)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * The key used for bookmarks and recently viewed lists.
     */
    public function learningKey(): string
    {
        return 'resource-'.$this->id;
    }

    /**
     * The resource language, in words.
     */
    public function languageLabel(): string
    {
        return self::LANGUAGES[$this->language] ?? $this->language;
    }
}
