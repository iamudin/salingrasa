<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int|null $user_id
 * @property int $emotion_id
 * @property string $content
 * @property string|null $photo_path
 * @property bool $is_anonymous
 * @property string|null $anonymous_id
 * @property int $support_count
 */
class Story extends Model
{
    use SoftDeletes, HasUuids;

    protected $guarded = [];

    protected static function booted()
    {
        static::created(function ($story) {
            try {
                if (request()->hasSession()) {
                    $posted = session('posted_emotions', []);
                    $posted[] = $story->emotion_id;
                    session(['posted_emotions' => array_unique($posted)]);
                }
            } catch (\Exception $e) {
                // Ignore if session is not available
            }
        });
    }

    protected function casts(): array
    {
        return [
            'is_anonymous' => 'boolean',
            'support_count' => 'integer',
        ];
    }

    /**
     * Get the display name for the story author.
     */
    public function getAuthorNameAttribute(): string
    {
        if ($this->is_anonymous) {
            return 'Anonim #' . ($this->anonymous_id ?? '0000');
        }

        return $this->user?->nickname ?? 'Pengguna';
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Emotion, $this>
     */
    public function emotion(): BelongsTo
    {
        return $this->belongsTo(Emotion::class);
    }

    /**
     * @return HasMany<Reaction, $this>
     */
    public function reactions(): HasMany
    {
        return $this->hasMany(Reaction::class);
    }

    /**
     * @return HasMany<Support, $this>
     */
    public function supports(): HasMany
    {
        return $this->hasMany(Support::class);
    }

    /**
     * @param Builder<Story> $query
     * @return Builder<Story>
     */
    public function scopeByEmotion(Builder $query, $emotionId): Builder
    {
        return $query->where('emotion_id', $emotionId);
    }

    /**
     * @param Builder<Story> $query
     * @return Builder<Story>
     */
    public function scopeRecent(Builder $query): Builder
    {
        return $query->orderByDesc('created_at');
    }
}
