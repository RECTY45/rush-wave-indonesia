<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'price',
        'stock',
        'rating',
        'sort_order',
        'short_description',
        'description',
        'image',
        'status',
    ];

    protected $casts = [
        'price'  => 'decimal:2',
        'rating' => 'decimal:1',
        'status' => 'boolean',
    ];

    // Auto-generate slug
    protected static function booted()
    {
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function specs()
    {
        return $this->hasMany(ProductSpec::class)->orderBy('sort_order');
    }

    public function sections()
    {
        return $this->hasMany(ProductSection::class)->orderBy('sort_order');
    }

    public function packages()
    {
        return $this->hasMany(ProductPackage::class)->orderBy('sort_order');
    }

    // Formatted price helper
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    // Main image URL with fallback
    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return url('storage/' . $this->image);
        }
        return url('assets/images/landing/boat-v1.png');
    }
}
