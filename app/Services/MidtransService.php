<?php

namespace App\Services;

use App\Models\Booking;
use Midtrans\Config;
use Midtrans\Snap;

/**
 * Pembungkus Midtrans Snap. Tanpa server key, aplikasi berjalan
 * dalam mode demo: pembayaran disimulasikan tanpa memanggil Midtrans.
 */
class MidtransService
{
    public function isConfigured(): bool
    {
        return filled(config('services.midtrans.server_key')) && filled(config('services.midtrans.client_key'));
    }

    public function snapScriptUrl(): string
    {
        return config('services.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function createSnapToken(Booking $booking): string
    {
        $this->configure();
        $booking->loadMissing('schedule.tourPackage');

        return Snap::getSnapToken([
            'transaction_details' => [
                'order_id' => $booking->code,
                'gross_amount' => $booking->total_amount,
            ],
            'item_details' => [[
                'id' => (string) $booking->schedule->tour_package_id,
                'price' => intdiv($booking->total_amount, $booking->participants),
                'quantity' => $booking->participants,
                'name' => mb_substr($booking->schedule->tourPackage->getTranslation('title', 'id'), 0, 50),
            ]],
            'customer_details' => [
                'first_name' => $booking->customer_name,
                'email' => $booking->email,
                'phone' => $booking->phone,
            ],
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function hasValidSignature(array $payload): bool
    {
        $expected = hash('sha512',
            ($payload['order_id'] ?? '').($payload['status_code'] ?? '').($payload['gross_amount'] ?? '').config('services.midtrans.server_key')
        );

        return $this->isConfigured() && hash_equals($expected, (string) ($payload['signature_key'] ?? ''));
    }

    /**
     * Menerjemahkan status transaksi Midtrans ke status booking.
     */
    public function bookingStatusFor(string $transactionStatus, ?string $fraudStatus = null): ?string
    {
        return match ($transactionStatus) {
            'settlement' => Booking::STATUS_PAID,
            'capture' => $fraudStatus === 'challenge' ? null : Booking::STATUS_PAID,
            'expire' => Booking::STATUS_EXPIRED,
            'deny', 'failure' => Booking::STATUS_FAILED,
            'cancel' => Booking::STATUS_CANCELLED,
            default => null,
        };
    }

    private function configure(): void
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }
}
