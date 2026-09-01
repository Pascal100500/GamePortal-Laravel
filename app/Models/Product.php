<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'short_description',
        'full_description',
        'price',
        'age_limit',
        'image_url',
        'screenshot1',
        'screenshot2',
        'screenshot3',
        'is_on_sale',
        'is_top_game',
        'is_active',
        'category_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
