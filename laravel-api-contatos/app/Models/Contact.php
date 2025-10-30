<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contact extends Model
{
     use HasFactory, SoftDeletes;

    protected $collection = 'contacts';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'score',
        'processed_at',
    ];

    protected $casts = [
        'score' => 'integer',
        'processed_at' => 'datetime',
    ];
}
