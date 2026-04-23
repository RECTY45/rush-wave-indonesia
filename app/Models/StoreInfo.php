<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreInfo extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'whatsapp',
        'email',
        'address',
        'google_maps',
        'operational_hours',
        'qris_image',
    ];
}
