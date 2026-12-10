<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class ItineraryItem extends Model
{
    use HasTranslations;

    protected $fillable = ['tour_package_id', 'day', 'title', 'description'];

    public array $translatable = ['title', 'description'];

    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class);
    }
}
