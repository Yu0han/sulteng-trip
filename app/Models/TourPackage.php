<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class TourPackage extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title', 'slug', 'summary', 'duration_days', 'price_per_person',
        'max_participants', 'includes', 'excludes', 'terms', 'cover', 'is_active',
    ];

    public array $translatable = ['title', 'summary', 'includes', 'excludes', 'terms'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'price_per_person' => 'integer'];
    }

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class);
    }

    public function itineraryItems(): HasMany
    {
        return $this->hasMany(ItineraryItem::class)->orderBy('day');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class)->orderBy('departure_date');
    }
}
