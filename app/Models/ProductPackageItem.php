<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPackageItem extends Model
{
    use HasFactory;

    protected $fillable = ['package_id', 'item', 'sort_order'];

    public function package()
    {
        return $this->belongsTo(ProductPackage::class, 'package_id');
    }
}
