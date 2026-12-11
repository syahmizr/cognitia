<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A signed-in user's saved, recently viewed or finished Learning Hub item (an article,
 * resource or activity). Only public content is recorded; nothing about a child.
 *
 * @property int $id
 * @property int $user_id
 * @property string $kind
 * @property string $item_type
 * @property string $item_key
 * @property string|null $title
 * @property string|null $url
 * @property CarbonInterface|null $updated_at
 */
#[Fillable(['user_id', 'kind', 'item_type', 'item_key', 'title', 'url'])]
class LearningActivity extends Model
{
    /**
     * What the user did with the item.
     *
     * @var list<string>
     */
    public const KINDS = ['saved', 'viewed', 'completed'];

    /**
     * The kinds of public item that can be recorded.
     *
     * @var list<string>
     */
    public const ITEM_TYPES = ['section', 'resource', 'activity', 'term'];

    /**
     * The most recently viewed items kept per user.
     */
    public const RECENT_LIMIT = 12;

    /**
     * Get the user.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
