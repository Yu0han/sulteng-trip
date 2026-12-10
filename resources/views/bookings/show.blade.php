@use('App\Support\Locale')
@use('App\Models\Booking')
@php($paid = $booking->status === Booking::STATUS_PAID)
<x-layouts.app :title="__('Pesanan :code', ['code' => $booking->code])">
    <div class="mx-auto flex max-w-3xl flex-col gap-6 px-6 pt-2 pb-20">
        <x-booking-steps :current="$paid ? 3 : 2" />
        <div class="muncul flex flex-col gap-5 rounded-[28px] p-6 shadow-[0_16px_48px_rgba(20,33,61,.12)] md:p-8">
            @if ($paid)
                <div class="flex flex-col items-center gap-3 py-2 text-center">
                    <span class="flex h-18 w-18 items-center justify-center rounded-full bg-[#E6F6EC]"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#1F8A4C" stroke-width="2.5" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg></span>
                    <h1 class="text-2xl font-extrabold">{{ __('Pemesanan berhasil') }}</h1>
                    <p class="leading-relaxed text-ink-soft">{{ __('Konfirmasi dan rincian perjalanan dikirim ke :email.', ['email' => $booking->email]) }}</p>
                </div>
            @else
                <div class="flex flex-col gap-1">
                    <h1 class="text-2xl font-extrabold">{{ __('Selesaikan pembayaran') }}</h1>
                    <p class="text-ink-soft">{{ __('Status') }}: <strong>{{ __(match ($booking->status) { Booking::STATUS_PENDING => 'Menunggu pembayaran', Booking::STATUS_EXPIRED => 'Kedaluwarsa', Booking::STATUS_FAILED => 'Gagal', Booking::STATUS_CANCELLED => 'Dibatalkan', default => $booking->status }) }}</strong></p>
                </div>
            @endif

            <dl class="grid grid-cols-2 gap-y-2 rounded-2xl bg-cloud p-5 text-[15px]">
                <dt class="text-muted">{{ __('Kode pesanan') }}</dt><dd class="text-right font-extrabold">{{ $booking->code }}</dd>
                <dt class="text-muted">{{ __('Paket') }}</dt><dd class="text-right font-semibold">{{ $booking->schedule->tourPackage->title }}</dd>
                <dt class="text-muted">{{ __('Berangkat') }}</dt><dd class="text-right font-semibold">{{ $booking->schedule->departure_date->locale(app()->getLocale())->translatedFormat('j F Y') }}</dd>
                <dt class="text-muted">{{ __('Peserta') }}</dt><dd class="text-right font-semibold">{{ $booking->participants }}</dd>
                <dt class="text-muted">{{ __('Total') }}</dt><dd class="text-right text-lg font-extrabold">{{ Locale::rupiah($booking->total_amount) }}</dd>
            </dl>

            @if ($booking->status === Booking::STATUS_PENDING)
                @if ($snapToken)
                    <button type="button" id="pay-button" class="tombol min-h-14 rounded-full bg-brand text-base font-extrabold text-white">{{ __('Bayar sekarang') }}</button>
                    <p class="text-center text-[13px] text-muted">{{ __('Virtual account bank, QRIS, dan e-wallet melalui Midtrans.') }}</p>
                    <script src="{{ $snapScriptUrl }}" data-client-key="{{ $clientKey }}"></script>
                    <script>
                        document.getElementById('pay-button').addEventListener('click', function () {
                            window.snap.pay(@js($snapToken), {
                                onSuccess: function () { window.location.reload(); },
                                onPending: function () { window.location.reload(); },
                            });
                        });
                    </script>
                @elseif ($demoMode)
                    <form method="post" action="{{ Locale::route('bookings.simulate', $booking) }}">
                        @csrf
                        <button type="submit" class="tombol min-h-14 w-full rounded-full bg-brand text-base font-extrabold text-white">{{ __('Simulasikan pembayaran berhasil') }}</button>
                    </form>
                @elseif ($paymentError)
                    <p class="rounded-2xl bg-[#FDF2F2] p-4 text-sm text-[#9B2C2C]">{{ $paymentError }}</p>
                @endif
            @endif
            <span class="self-center rounded-lg bg-[#FFF4D6] px-3 py-1.5 text-xs text-[#6B5000]">{{ $demoMode ? __('Mode demo: pembayaran hanya simulasi') : __('Mode sandbox: pembayaran hanya simulasi') }}</span>
        </div>
    </div>
</x-layouts.app>
