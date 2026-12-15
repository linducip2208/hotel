<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RfmSegmentRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'segment_name',
        'recency_min',
        'frequency_min',
        'monetary_min',
        'color',
        'description',
        'auto_actions',
        'is_active',
    ];

    protected $casts = [
        'auto_actions' => 'array',
        'is_active' => 'boolean',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
