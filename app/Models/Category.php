<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'color',
        'description',
        'is_public',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Générer un slug unique automatiquement à partir du name
    protected static function booted(): void
    {
        static::creating(function (Category $category) {
            if (empty($category->slug)) {
                $category->slug = static::uniqueSlug($category->name);
            }
        });

        static::updating(function (Category $category) {
            // si le name change et qu'aucun slug manuel n'est fourni, on regénère
            if ($category->isDirty('name') && $category->getOriginal('name') !== $category->name && !$category->isDirty('slug')) {
                $category->slug = static::uniqueSlug($category->name, $category->id);
            }
        });
    }

    protected static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;

        while (static::query()
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->where('slug', $slug)->exists()
        ) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
