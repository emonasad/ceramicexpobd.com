<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForeignRegistration extends Model
{
    use HasFactory;
        // If the table name is not the plural of the model name (it is 'foreign_registrations' here)
    protected $table = 'foreign_registrations';
    
    // Optionally, you can specify the fillable fields to protect against mass-assignment vulnerabilities
    protected $fillable = [
        'name',
        'company_name',
        'phone',
        'email',
        'country'
    ];
}
