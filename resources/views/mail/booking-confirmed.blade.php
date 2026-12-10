<x-mail::message>
# {{ __('Terima kasih, :name!', ['name' => $booking->customer_name]) }}

{{ __('Pemesanan kamu sudah lunas.') }}

- **{{ __('Kode pesanan') }}:** {{ $booking->code }}
- **{{ __('Paket') }}:** {{ $booking->schedule->tourPackage->title }}
- **{{ __('Berangkat') }}:** {{ $booking->schedule->departure_date->translatedFormat('j F Y') }}
- **{{ __('Peserta') }}:** {{ $booking->participants }}
- **{{ __('Total') }}:** {{ App\Support\Locale::rupiah($booking->total_amount) }}

{{ __('Pemandu kami akan menghubungi kamu lewat WhatsApp untuk detail titik kumpul.') }}

{{ config('app.name') }}
</x-mail::message>
