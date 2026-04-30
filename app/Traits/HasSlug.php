<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug()
    {
        static::creating(function ($model) {
            $field = $model->slugSource ?? 'name';

            if (empty($model->slug) && !empty($model->$field)) {
                $model->slug = Str::slug($model->$field);
            }
        });
    }
}
