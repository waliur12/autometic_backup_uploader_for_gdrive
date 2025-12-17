<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackupFile extends Model
{
   protected $fillable = [
        'original_name',
        'encrypted_name',
        'file_id',
        'iv',
        'size',
        'status',
        'meta'
    ];

    protected $casts = [
        'meta' => 'array'
    ];
}
