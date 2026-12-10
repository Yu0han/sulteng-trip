<?php

namespace App\Services;

use App\Mail\BookingConfirmed;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\TourPackage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    /**
     * Membuat booking dan langsung menahan kursi agar jadwal tidak terjual melebihi kuota.
     *
     * @param  array{schedule_id: int, participants: int, customer_name: string, email: string, phone: string}  $data
     */
    public function create(TourPackage $package, array $data): Booking
    {
        return DB::transaction(function () use ($package, $data): Booking {
            $schedule = Schedule::whereKey($data['schedule_id'])->lockForUpdate()->firstOrFail();

            if ($schedule->remainingQuota() < $data['participants']) {
                throw ValidationException::withMessages([
                    'participants' => __('Kursi tersisa untuk jadwal ini hanya :count.', ['count' => $schedule->remainingQuota()]),
                ]);
            }

            $schedule->increment('booked', $data['participants']);

            return Booking::create([
                'code' => 'ST-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                'schedule_id' => $schedule->id,
                'user_id' => auth()->id(),
                'customer_name' => $data['customer_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'participants' => $data['participants'],
                'total_amount' => $package->price_per_person * $data['participants'],
                'status' => Booking::STATUS_PENDING,
            ]);
        });
    }

    /**
     * Mengubah status booking. Kursi dilepas lagi bila booking gagal, kedaluwarsa, atau dibatalkan.
     */
    public function updateStatus(Booking $booking, string $status): void
    {
        DB::transaction(function () use ($booking, $status): void {
            $booking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if ($booking->status !== Booking::STATUS_PENDING || $status === $booking->status) {
                return;
            }

            $booking->update(['status' => $status]);

            if ($status === Booking::STATUS_PAID) {
                $booking->payment()->updateOrCreate([], ['status' => 'paid', 'paid_at' => now()]);
                Mail::to($booking->email)->queue(new BookingConfirmed($booking));

                return;
            }

            $booking->schedule()->decrement('booked', $booking->participants);
        });
    }
}
