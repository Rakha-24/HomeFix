<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'icon',
        'short_description',
        'description',
        'problems',
        'benefits',
        'scope_of_work',
        'image_path',
        'is_featured',
    ];

    protected $casts = [
        'problems' => 'array',
        'benefits' => 'array',
        'scope_of_work' => 'array',
        'is_featured' => 'boolean',
    ];

    public const CATEGORIES = [
        'cleaning' => 'Cleaning Services',
        'repairs' => 'Home Repairs',
        'maintenance' => 'Maintenance Services',
        'outdoor' => 'Outdoor Services',
    ];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class)->orderBy('sort_order');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }
}
