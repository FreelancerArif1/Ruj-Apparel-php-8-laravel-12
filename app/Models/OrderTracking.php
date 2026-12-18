<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderTracking extends Model
{
    protected $fillable = [
        'code',
        'product',
        'fabric',
        'color',
        'size',
        'delivery_date',
        'thumbnail',
        'stage_index',
        'homepage',
        'serial',
        'status',
        'active',
    ];

    protected $casts = [
        'delivery_date' => 'date',
        'stage_index' => 'integer',
    ];

    // All production stages
    public static function stages()
    {
        return [
            0 => 'Confirmed',
            1 => 'Cutting',
            2 => 'Stitching',
            3 => 'Finishing',
            4 => 'QC Check',
            5 => 'Packing',
            6 => 'Shipped',
        ];
    }

    // Progress percentage according to stage
    public static function progressPercentages()
    {
        return [
            0 => 0,
            1 => 15,
            2 => 30,
            3 => 45,
            4 => 65,
            5 => 85,
            6 => 100,
        ];
    }

    // Dynamic Status
    public function getStatusAttribute()
    {
        return self::stages()[$this->stage_index] ?? 'Unknown';
    }

    // Dynamic Progress Percentage
    public function getProgressPercentAttribute()
    {
        return self::progressPercentages()[$this->stage_index] ?? 0;
    }

    // Dynamic Updated Label
    public function getUpdatedLabelAttribute()
    {
        return $this->updated_at
            ? $this->updated_at->format('F d, Y')
            : '';
    }
}
