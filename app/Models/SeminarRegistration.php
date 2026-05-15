<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeminarRegistration extends Model
{
    use HasFactory;
    protected $table = 'seminar_registrations'; // যদি convention ভিন্ন হয়
    
    protected $fillable = [
        'seminar_topic_id',
        'name',
        'country',
        'country_code',
        'phone',
        'email',
        'profession',
        'address',
        'company_name'
    ];
    public $timestamps = false;

    // Relation to SeminarTopic
    public function topic()
    {
        return $this->belongsTo(SeminarTopic::class, 'seminar_topic_id');
    }
}
