<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    protected $fillable = ['tour_package_id', 'departure_date', 'quota', 'booked'];

    protected function casts(): array
    {
        return ['departure_date' => 'date'];
    }

    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function remainingQuota(): int
    {
        return max(0, $this->quota - $this->booked);
    }
}
