<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Translatable\HasTranslations;

class Destination extends Model
{
    use HasTranslations;

    protected $fillable = [
        'region_id', 'category_id', 'name', 'slug', 'description',
        'how_to_get_there', 'lat', 'lng', 'cover', 'is_featured',
    ];

    public array $translatable = ['name', 'description', 'how_to_get_there'];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'lat' => 'float', 'lng' => 'float'];
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tourPackages(): BelongsToMany
    {
        return $this->belongsToMany(TourPackage::class);
    }
}
