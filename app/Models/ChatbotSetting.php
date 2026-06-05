<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatbotSetting extends Model
{
    protected $fillable = ['is_visible', 'greeting_message', 'quick_actions'];

    protected $casts = [
        'is_visible' => 'boolean',
        'quick_actions' => 'array',
    ];
}
