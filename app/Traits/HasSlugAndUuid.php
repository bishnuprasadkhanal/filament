<?php

namespace App\Traits;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

trait HasSlugAndUuid
{
    public static function bootHasSlugAndUuid()
    {
        static::creating(function ($model) {
            $table = $model->getTable();
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid();
            }

            if (!Schema::hasColumn($table, 'slug')) {
                return;
            }

            $slugSource = $model->name ?? $model->title ?? null;

            if (!empty($slugSource) && empty($model->slug)) {
                $model->slug = static::generateUniqueSlug($model, $slugSource);
            }
        });
    }

    protected static function generateUniqueSlug($model, $source)
    {
        $slug = Str::slug($source);
        $count = $model->where('slug', 'LIKE', "{$slug}%")->count();

        return $count ? "{$slug}-" . ($count + 1) : $slug;
    }
}
