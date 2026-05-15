<?php

namespace App\Models;

use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class PostEvent extends Model implements HasMedia
{
    use InteractsWithMedia, HasFactory;

    protected $table = 'post_events';
    protected $fillable = [
        'title',
        'slug',
        'event_year',
        'postevent_pdf'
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
