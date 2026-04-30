<?php

namespace App\Models;

use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasSlug;

    protected $fillable = [
        'name',
        'slug',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'description',
        'image',
        'is_active',
    ];
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
