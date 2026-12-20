<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'description',
        'status',
        'project_type',
        'is_featured',
        'thumbnail',
        'repository_url',
        'live_url',
        'technology',
        'project_date',
    ];

    protected static function booted(): void
    {
        static::creating(function (Project $project) {
            if (! empty($project->slug)) {
                return;
            }

            $baseSlug = Str::slug($project->title) ?: 'project';
            $slug = $baseSlug;
            $counter = 2;

            while (static::withTrashed()->where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $project->slug = $slug;
        });
    }

    protected function casts(): array
    {
        return [
            'project_date' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->when($filters['technology'] ?? null, function ($q, $tech) {
                $q->where('technology', $tech);
            })
            ->when($filters['category'] ?? null, function ($q, $category) {
                $q->whereHas('category', function ($sub) use ($category) {
                    $sub->where('slug', $category);
                });
            })
            ->when($filters['type'] ?? null, function ($q, $type) {
                if ($type === 'actual') {
                    $q->whereIn('project_type', ['actual', 'planned']);
                } else {
                    $q->where('project_type', $type);
                }
            })
            ->when($filters['status'] ?? null, function ($q, $status) {
                $q->where('status', $status);
            });
    }

    public function scopeSortBy(Builder $query, ?string $sort): Builder
    {
        if ($sort === 'oldest') {
            return $query->orderBy('project_date', 'asc');
        }

        if ($sort === 'newest') {
            return $query->orderBy('project_date', 'desc');
        }

        // Default listing prioritizes real/planned projects before practice samples.
        return $query
            ->orderByRaw("CASE WHEN project_type = 'actual' THEN 0 WHEN project_type = 'planned' THEN 1 ELSE 2 END")
            ->orderByDesc('is_featured')
            ->latest();
    }

    public function typeLabel(): string
    {
        return match ($this->project_type) {
            'actual' => 'Selected Work',
            'planned' => 'In Planning',
            default => 'Practice & Demo',
        };
    }

    public function thumbnailUrl(): ?string
    {
        if (! $this->thumbnail) {
            return null;
        }

        if (str_starts_with($this->thumbnail, 'http://') || str_starts_with($this->thumbnail, 'https://')) {
            return $this->thumbnail;
        }

        if (str_starts_with($this->thumbnail, 'images/')) {
            return asset($this->thumbnail);
        }

        return asset('storage/' . $this->thumbnail);
    }

    public function isResponsiveConceptCover(): bool
    {
        return $this->project_type === 'planned'
            && str_ends_with((string) $this->thumbnail, 'tp-laboratory-research-group-android-app.jpg');
    }

    public function isContextualPhotoCover(): bool
    {
        return str_starts_with((string) $this->thumbnail, 'images/projects/demo/');
    }

    public function coverAltText(): string
    {
        if ($this->isResponsiveConceptCover()) {
            return 'Tangkapan layar versi responsif mobile website TP Laboratory Research Group sebagai konsep adaptasi aplikasi Android';
        }

        if ($this->isContextualPhotoCover()) {
            return 'Foto kontekstual untuk proyek ' . $this->title;
        }

        return 'Tangkapan layar asli ' . $this->title;
    }

    public function plateThemeClass(): string
    {
        return match ($this->category?->slug) {
            'mobile-app' => 'project-plate-mobile',
            'backend-services' => 'project-plate-backend',
            'iot-automation' => 'project-plate-iot',
            default => 'project-plate-web',
        };
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order');
    }
}
