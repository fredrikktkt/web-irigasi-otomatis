<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessKey extends Model
{
    use HasFactory;

    // Tambahkan ini agar data bisa disimpan ke database
    protected $fillable = [
        'key_code',
        'label',
    ];
}