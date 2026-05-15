<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeminarTopic extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'date',
        'time',
        'status'
    ];
    
    public function registrations()
    {
        return $this->hasMany(SeminarRegistration::class, 'seminar_topic_id');
    }
}
