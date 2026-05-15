<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExhibitorManual extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'category',
        'ex_manual_pdf',
        'description'
    ];

    public static function generateUniqueSlug($title)
    {
        $slug = Str::slug($title);
        $counter = 1;

        while (self::where('slug', $slug)->exists()) {
            $slug = Str::slug($title) . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
