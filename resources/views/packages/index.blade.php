@use('App\Support\Locale')
<x-layouts.app :title="__('Paket Tur')">
    <div class="mx-auto flex max-w-7xl flex-col gap-8 px-6 pt-2 pb-20">
        <div class="flex flex-col gap-3 rounded-[32px] bg-sky p-8 md:p-12">
            <nav class="text-sm font-semibold text-muted" aria-label="breadcrumb"><a href="{{ Locale::route('home') }}" class="text-brand">{{ __('Beranda') }}</a> / {{ __('Paket Tur') }}</nav>
            <h1 class="muncul text-4xl font-extrabold tracking-tight md:text-[52px]">{{ __('Paket tur Sulawesi Tengah') }}</h1>
            <p class="muncul tunda-1 max-w-2xl text-[17px] leading-relaxed text-ink-soft">{{ __('Dipandu operator lokal. Pilih tanggal, pesan, dan bayar online.') }}</p>
        </div>
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($packages as $package)
                <x-package-card :package="$package" />
            @empty
                <p class="text-ink-soft">{{ __('Belum ada paket aktif.') }}</p>
            @endforelse
        </div>
    </div>
</x-layouts.app>
