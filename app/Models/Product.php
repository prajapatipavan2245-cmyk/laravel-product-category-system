<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'compare_price',
        'image',
        'gallery_images',
        'stock_quantity',
        'status',
        'featured'
    ];

    protected $casts = [
        'gallery_images' => 'array'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getGalleryImagesAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    public function setGalleryImagesAttribute($value)
    {
        $this->attributes['gallery_images'] = $value ? json_encode($value) : null;
    }
}