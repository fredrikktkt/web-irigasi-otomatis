<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class WateringLog extends Model
{
    protected $fillable = [
        'device_id',
        'sensor_value',
        'moisture_percent',
        'status',
    ];
}