<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\TourPackage;
use App\Services\BookingService;
use App\Services\MidtransService;
use App\Support\Locale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class BookingController extends Controller
{
    public function create(Request $request, TourPackage $package): View|RedirectResponse
    {
        $schedule = Schedule::where('tour_package_id', $package->id)
            ->whereDate('departure_date', '>=', now()->toDateString())
            ->find($request->integer('schedule_id'));

        if (! $schedule) {
            return redirect(Locale::route('packages.show', $package))
                ->withErrors(['schedule_id' => __('Jadwal yang dipilih tidak tersedia.')]);
        }

        $participants = max(1, min($request->integer('participants', 1), $package->max_participants));

        return view('bookings.create', compact('package', 'schedule', 'participants'));
    }

    public function store(StoreBookingRequest $request, TourPackage $package, BookingService $bookings): RedirectResponse
    {
        $booking = $bookings->create($package, $request->validated());

        return redirect(Locale::route('bookings.show', $booking));
    }

    public function show(Booking $booking, MidtransService $midtrans): View
    {
        $booking->load('schedule.tourPackage', 'payment');
        $snapToken = null;
        $paymentError = null;

        if ($booking->status === Booking::STATUS_PENDING && $midtrans->isConfigured()) {
            $snapToken = $booking->payment?->snap_token;

            if (! $snapToken) {
                try {
                    $snapToken = $midtrans->createSnapToken($booking);
                    $booking->payment()->updateOrCreate([], ['provider' => 'midtrans', 'snap_token' => $snapToken, 'status' => 'pending']);
                } catch (Throwable $exception) {
                    report($exception);
                    $paymentError = __('Gagal menghubungi Midtrans. Coba muat ulang halaman ini.');
                }
            }
        }

        return view('bookings.show', [
            'booking' => $booking,
            'snapToken' => $snapToken,
            'paymentError' => $paymentError,
            'demoMode' => ! $midtrans->isConfigured(),
            'snapScriptUrl' => $midtrans->snapScriptUrl(),
            'clientKey' => config('services.midtrans.client_key'),
        ]);
    }

    /**
     * Mode demo (tanpa kunci Midtrans): mensimulasikan pembayaran berhasil.
     */
    public function simulatePayment(Booking $booking, MidtransService $midtrans, BookingService $bookings): RedirectResponse
    {
        abort_if($midtrans->isConfigured(), 404);

        $booking->payment()->updateOrCreate([], ['provider' => 'demo', 'method' => 'simulasi', 'status' => 'pending']);
        $bookings->updateStatus($booking, Booking::STATUS_PAID);

        return redirect(Locale::route('bookings.show', $booking));
    }
}
