<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'name' => 'array',
        'description' => 'array',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function getName(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        // ប្រសិនបើភាសាដែលចង់បានមិនមាន → fallback ទៅភាសាដំបូងក្នុង array (ជៀសវាង error/empty)
        return $this->name[$locale] ?? $this->name[array_key_first($this->name)] ?? '';
    }

    public function getDescription(?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();

        return $this->description[$locale] ?? null;
    }
}
