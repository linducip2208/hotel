<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceLog extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'date' => 'date',
        'clock_in' => 'datetime',
        'clock_out' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    protected static function booted(): void
    {
        // HH: tolak absensi karyawan nonaktif di level model (semua jalur).
        static::creating(function (AttendanceLog $log) {
            $employee = $log->relationLoaded('employee')
                ? $log->employee
                : Employee::find($log->employee_id);
            if ($employee && ! $employee->is_active) {
                throw new \RuntimeException('Karyawan tidak aktif — absensi ditolak.');
            }
        });
    }
}
