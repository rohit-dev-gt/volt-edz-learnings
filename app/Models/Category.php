<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;


class Category extends Model
{

use SoftDeletes;
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'thumbnail',
        'parent_id',
        'is_active',
        'sort_order',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'json_schema'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'seo_keywords' => 'array'
    ];

    // Parent category
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Child categories
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Only root/parent categories
    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }

    // Only active categories
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}