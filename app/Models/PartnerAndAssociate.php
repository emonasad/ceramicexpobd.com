<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class PartnerAndAssociate extends Model implements HasMedia
{
    use InteractsWithMedia, HasFactory;

    protected $table = 'partners_and_associates';
    protected $fillable = [
        'category',
        'title',
        'sub_title',
        'link',
    ];

    public const CATEGORY_SELECT = [
        'associatePartners' => 'Associate Partners',
        'internationalEventPartner' => 'International Event Partner',
        'supportPartners' => 'Support Partners',
        'knowledgePartners' => 'Knowledge Partners',
        'strategicPartner' => 'Strategic Partner',
        'officialMagazine' => 'Official Magazine',
        'mediaPartners' => 'Media Partners',
        'hospitalityPartners' => 'Hospitality Partners',
        'foodPartner' => 'Food Partner',
    ];

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')->fit('crop', 50, 50);
        $this->addMediaConversion('preview')->fit('crop', 120, 120);
    }

    public function getImageAttribute()
    {
        $file = $this->getMedia('image')->last();
        if ($file) {
            $file->url       = $file->getUrl();
            $file->thumbnail = $file->getUrl('thumb');
            $file->preview   = $file->getUrl('preview');
        }

        return $file;
    }

    public function getMobileImageAttribute()
    {
        $file = $this->getMedia('mobile_image')->last();
        if ($file) {
            $file->url       = $file->getUrl();
            $file->thumbnail = $file->getUrl('thumb');
            $file->preview   = $file->getUrl('preview');
        }

        return $file;
    }
}
