<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscribeManage extends Model
{
    use HasFactory;

    protected $table = 'subscribe_manage';

    protected $fillable = [
        'email',
        'subscribed_at',
    ];
}
