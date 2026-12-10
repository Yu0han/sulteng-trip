<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\BookingService;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransNotificationController extends Controller
{
    public function __invoke(Request $request, MidtransService $midtrans, BookingService $bookings): JsonResponse
    {
        $payload = $request->all();

        if (! $midtrans->hasValidSignature($payload)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $booking = Booking::where('code', $payload['order_id'] ?? null)->first();

        if (! $booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        if ((int) round((float) ($payload['gross_amount'] ?? 0)) !== $booking->total_amount) {
            return response()->json(['message' => 'Amount mismatch'], 422);
        }

        $booking->payment()->updateOrCreate([], [
            'provider' => 'midtrans',
            'transaction_id' => $payload['transaction_id'] ?? null,
            'method' => $payload['payment_type'] ?? null,
            'status' => $payload['transaction_status'] ?? 'unknown',
            'payload' => $payload,
        ]);

        $status = $midtrans->bookingStatusFor((string) ($payload['transaction_status'] ?? ''), $payload['fraud_status'] ?? null);

        if ($status) {
            $bookings->updateStatus($booking, $status);
        }

        return response()->json(['message' => 'OK']);
    }
}
