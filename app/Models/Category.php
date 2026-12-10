<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    use HasTranslations;

    protected $fillable = ['name', 'slug', 'icon'];

    public array $translatable = ['name'];

    public function destinations(): HasMany
    {
        return $this->hasMany(Destination::class);
    }
}
