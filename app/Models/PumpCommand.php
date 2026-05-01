<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PumpCommand extends Model
{
    protected $fillable = [
        'device_id',
        'pump_on',
        'mode',
        'rain_pause',
    ];
}