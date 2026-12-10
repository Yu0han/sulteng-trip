<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    public const STATUS_PENDING = 'menunggu_pembayaran';

    public const STATUS_PAID = 'lunas';

    public const STATUS_EXPIRED = 'kedaluwarsa';

    public const STATUS_FAILED = 'gagal';

    public const STATUS_CANCELLED = 'dibatalkan';

    protected $fillable = [
        'code', 'schedule_id', 'user_id', 'customer_name', 'email',
        'phone', 'participants', 'total_amount', 'status',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
