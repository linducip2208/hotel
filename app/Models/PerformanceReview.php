<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerformanceReview extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'review_date' => 'date',
        'period_start' => 'date',
        'period_end' => 'date',
        'scores' => 'array',
        'goals' => 'array',
        'acknowledged_at' => 'datetime',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    protected static function booted(): void
    {
        // HH: nilai default diturunkan dari skor bila tidak diisi eksplisit;
        // ulasan final terkunci.
        static::saving(function (PerformanceReview $review) {
            if (empty($review->overall_rating) && is_array($review->scores) && $review->scores !== []) {
                $review->overall_rating = round(
                    array_sum($review->scores) / max(1, count($review->scores)), 1
                );
            }
            if ($review->exists) {
                $original = $review->getOriginal('status');
                if (in_array($original, ['completed', 'acknowledged'], true)
                    && $review->isDirty(array_diff(array_keys($review->getAttributes()), ['status', 'acknowledged_at', 'updated_at']))
                    && ! ($original === 'completed' && $review->status === 'acknowledged')
                ) {
                    return false; // batalkan: konten review final tidak bisa diubah
                }
            }
        });
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
