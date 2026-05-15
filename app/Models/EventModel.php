<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EventModel extends Model
{
    use HasFactory;

    public $table = 'events';

    protected $fillable = [
        'title',
        'slug',
        'description',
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
