<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SensorLog extends Model
{
    // Kolom yang boleh diisi
    protected $fillable = [
        'device_id',
        'sensor_value',
        'moisture_percent',
    ];
}