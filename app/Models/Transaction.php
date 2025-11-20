<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model {
    protected $fillable = [
        'id',
        'user_id',
        'external_id',
        'amount',
        'type',
        'status',
        'gateway_response'
    ];

    protected $casts = [
        'gateway_response' => 'array',
    ];
}
