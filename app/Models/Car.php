<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'vin', 'name', 'year', 'make', 'model', 'odometer', 'engine',
        'location', 'title', 'damage', 'lot', 'about', 'vehicle_location',
        'primary_damage', 'price', 'image_urls', 'link', 'link2', 'block_href', 'video_link'
    ];

    protected $casts = [
        'image_urls' => 'array', // لتحويل JSON إلى مصفوفة تلقائيًا
    ];
}
