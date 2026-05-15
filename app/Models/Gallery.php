<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Gallery extends Model implements HasMedia
{
    use InteractsWithMedia, HasFactory;

    protected $table    = 'galleries';
    protected $fillable = [
        'title',
        'slug',
        'event_year',
        'parent_id',
        'postevent_pdf',
    ];

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Gallery::class, 'parent_id')->orderBy('title');
    }

    public function scopeYears(Builder $query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeSubcategories(Builder $query)
    {
        return $query->whereNotNull('parent_id');
    }

    public function getDisplayYearAttribute()
    {
        return $this->parent?->event_year ?? $this->event_year;
    }

    public static function generateUniqueSlug($title)
    {
        $slug    = Str::slug($title);
        $counter = 1;

        while (self::where('slug', $slug)->exists()) {
            $slug = Str::slug($title) . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public static function findOrCreateYear(string $year): self
    {
        return self::firstOrCreate(
            [
                'event_year' => $year,
                'parent_id'  => null,
            ],
            [
                'title' => $year . ' Gallery',
                'slug'  => self::generateUniqueSlug('gallery-' . $year),
            ]
        );
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover_image')->singleFile();
        $this->addMediaCollection('image');
    }
}
