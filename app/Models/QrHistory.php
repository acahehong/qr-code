<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrHistory extends Model
{
    protected $fillable = [
        'email',
        'subject',
        'message',
        'qr_data',
        'order_id',
        'is_paid'
    ];
}