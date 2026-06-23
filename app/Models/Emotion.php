<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $slug
 * @property string $emoji
 * @property string $label
 * @property string $color
 * @property string|null $prompt_intro
 * @property string $prompt_question
 * @property int $sort_order
 */
class Emotion extends Model
{
    use HasUuids;

    protected $guarded = [];

    /**
     * @return HasMany<Story, $this>
     */
    public function stories(): HasMany
    {
        return $this->hasMany(Story::class);
    }

    /**
     * @return HasMany<EmotionReaction, $this>
     */
    public function emotionReactions(): HasMany
    {
        return $this->hasMany(EmotionReaction::class);
    }

    /**
     * @return HasMany<EmotionLog, $this>
     */
    public function emotionLogs(): HasMany
    {
        return $this->hasMany(EmotionLog::class);
    }

    public static function findBySlug(string $slug): ?self
    {
        return static::where('slug', $slug)->first();
    }
}
