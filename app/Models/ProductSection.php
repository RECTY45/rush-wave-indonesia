<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'title', 'description',
        'image', 'image_position', 'sort_order',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
