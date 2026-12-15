<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RateScraperTarget extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'name',
        'website_url',
        'stars',
        'address',
        'distance_km',
        'is_active',
        'ota_urls',
        'room_type_mapping',
    ];

    protected $casts = [
        'ota_urls' => 'array',
        'room_type_mapping' => 'array',
        'is_active' => 'boolean',
        'distance_km' => 'decimal:1',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function logs()
    {
        return $this->hasMany(RateScraperLog::class);
    }
}
