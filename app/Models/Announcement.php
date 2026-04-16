<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'title',
        'body',
        'category',
        'is_active',
        'publish_on_home',
        'sort_order',
        'starts_at',
        'ends_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'publish_on_home' => 'boolean',
            'sort_order' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    /**
     * Shown on the public homepage: published, in date window, ordered.
     *
     * Window is inclusive: visible while start <= now <= end (null start = no lower bound;
     * null end = no upper bound). At the exact end timestamp it still shows; after that it hides.
     */
    public function scopeForHomePage(Builder $query): Builder
    {
        $now = Carbon::now();

        return $query
            ->where('publish_on_home', true)
            ->where(function (Builder $q) use ($now) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function (Builder $q) use ($now) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            })
            ->orderBy('sort_order')
            ->orderByDesc('updated_at');
    }

    public function categoryLabel(): string
    {
        $key = $this->category ?: config('wbs_announcements.default_category', 'general');

        return config('wbs_announcements.categories.'.$key, ucfirst(str_replace('_', ' ', $key)));
    }

    /** Admin: would this row appear on the home page right now? */
    public function isLiveOnHomeNow(): bool
    {
        if (! $this->publish_on_home) {
            return false;
        }
        $now = Carbon::now();
        if ($this->starts_at && $this->starts_at->gt($now)) {
            return false;
        }
        if ($this->ends_at && $this->ends_at->lt($now)) {
            return false;
        }

        return true;
    }

    public function homeVisibilityAdminLabel(): string
    {
        if (! $this->publish_on_home) {
            return 'Off home';
        }
        $now = Carbon::now();
        if ($this->starts_at && $this->starts_at->gt($now)) {
            return 'Scheduled';
        }
        if ($this->ends_at && $this->ends_at->lt($now)) {
            return 'Ended';
        }

        return 'Live';
    }
}
