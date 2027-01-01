<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BotLog extends Model
{
    protected $fillable = [
        'question',
        'answer',
        'steps',
        'response_time_ms',
    ];

    protected $casts = [
        'steps' => 'array',
    ];
}
