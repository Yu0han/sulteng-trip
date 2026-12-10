<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    protected $fillable = ['name', 'slug', 'type'];

    public function destinations(): HasMany
    {
        return $this->hasMany(Destination::class);
    }
}
