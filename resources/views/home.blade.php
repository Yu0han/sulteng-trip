@use('App\Support\Locale')
<x-layouts.app>
    <section class="mx-auto max-w-7xl px-6 pt-4">
        <div class="relative flex min-h-[560px] items-center overflow-hidden rounded-[36px] bg-sky md:min-h-[620px]">
            <div class="zoom-masuk absolute inset-0" aria-hidden="true">
                <svg viewBox="0 0 1232 620" preserveAspectRatio="xMidYMid slice" class="h-full w-full">
                    <rect width="1232" height="620" fill="#CFE2F7"/>
                    <circle cx="1010" cy="130" r="60" fill="#FFF3C4"/>
                    <path d="M700 490 C780 390 860 380 930 440 C980 410 1050 420 1100 490 Z" fill="#7FB08B"/>
                    <path d="M1040 490 C1090 440 1160 435 1210 470 C1220 465 1228 466 1232 470 V490 Z" fill="#6B9E78"/>
                    <ellipse cx="920" cy="492" rx="230" ry="10" fill="#F6E7B8"/>
                    <rect y="490" width="1232" height="130" fill="#7DB7E8"/>
                    <path d="M0 530 q40 -10 80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0" stroke="#E6F2FC" stroke-width="2" fill="none" opacity=".7"/>
                    <path d="M0 580 q40 -10 80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0 t80 0" stroke="#E6F2FC" stroke-width="2" fill="none" opacity=".5"/>
                </svg>
            </div>
            <div class="relative flex max-w-2xl flex-col gap-5 p-8 md:p-16">
                <span class="muncul self-start rounded-full bg-white px-3.5 py-2 text-[13px] font-bold text-brand">{{ __('Khusus Sulawesi Tengah') }}</span>
                <h1 class="muncul tunda-1 text-5xl font-extrabold leading-[1.04] tracking-tight md:text-[68px]">{{ __('Liburan ke Sulteng, dibuat gampang.') }}</h1>
                <p class="muncul tunda-2 text-lg leading-relaxed text-ink-soft">{{ __('Pilih destinasi, baca panduannya, lalu pesan paket tur dari pemandu lokal dalam beberapa klik.') }}</p>
                <form action="{{ Locale::route('destinations.index') }}" method="get" class="muncul tunda-3 flex flex-wrap gap-2 rounded-[28px] bg-white p-2 shadow-[0_10px_30px_rgba(20,33,61,.12)] sm:rounded-full">
                    <label class="flex min-w-60 flex-1 items-center gap-2.5 px-4 text-sm text-muted">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
                        <span class="sr-only">{{ __('Cari destinasi') }}</span>
                        <input type="search" name="q" placeholder="{{ __('Mau liburan ke mana?') }}" class="min-h-12 flex-1 border-0 text-base text-ink outline-none">
                    </label>
                    <button type="submit" class="tombol min-h-[52px] rounded-full bg-brand px-7 text-base font-bold text-white">{{ __('Cari') }}</button>
                </form>
            </div>
            <div class="melayang absolute right-12 top-16 hidden flex-col gap-0.5 rounded-[18px] bg-white px-4.5 py-3.5 shadow-[0_12px_28px_rgba(20,33,61,.14)] lg:flex">
                <span class="text-xs text-muted">{{ __('Destinasi') }}</span>
                <span class="text-[22px] font-extrabold">{{ trans_choice(':count wilayah', $regionCount, ['count' => $regionCount]) }}</span>
            </div>
            <div class="melayang-2 absolute bottom-18 right-30 hidden flex-col gap-0.5 rounded-[18px] bg-sun px-4.5 py-3.5 lg:flex">
                <span class="text-xs text-[#4A3A00]">{{ __('Bayar aman') }}</span>
                <span class="text-lg font-extrabold">{{ __('Transfer, QRIS, e-wallet') }}</span>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-6">
        <section class="flex flex-col gap-7 pt-18 pb-8">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h2 class="text-4xl font-extrabold tracking-tight">{{ __('Destinasi favorit') }}</h2>
                <div class="flex flex-wrap gap-2 text-sm font-semibold">
                    <a href="{{ Locale::route('destinations.index') }}" class="rounded-full bg-ink px-4 py-2.5 text-white">{{ __('Semua') }}</a>
                    @foreach ($categories as $category)
                        <a href="{{ Locale::route('destinations.index', ['kategori' => $category->slug]) }}" class="rounded-full bg-chip px-4 py-2.5 text-ink transition-colors hover:bg-brand hover:text-white">{{ $category->name }}</a>
                    @endforeach
                </div>
            </div>
            @if ($featured->isNotEmpty())
                <div class="grid auto-rows-[240px] grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($featured as $index => $destination)
                        <a href="{{ Locale::route('destinations.show', $destination) }}" @class(['kotak relative overflow-hidden rounded-[28px]', 'sm:col-span-2 sm:row-span-2' => $index === 0, 'sm:col-span-2' => $index === 1])>
                            <x-picture :src="$destination->cover" :alt="$destination->name" :tone="$destination->category->slug" class="absolute inset-0 h-full w-full" />
                            <span @class(['absolute bottom-4 left-4 flex flex-col rounded-2xl bg-white/90 px-4 py-2.5 text-ink', 'sm:bottom-5 sm:left-5 sm:right-5 sm:px-5 sm:py-4' => $index === 0])>
                                <span @class(['font-extrabold', 'text-[22px]' => $index === 0, 'text-base' => $index > 0])>{{ $destination->name }}</span>
                                @if ($index === 0)
                                    <span class="text-sm text-muted">{{ $destination->region->name }}</span>
                                @endif
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="flex flex-col gap-7 py-12">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h2 class="text-4xl font-extrabold tracking-tight">{{ __('Paket tur populer') }}</h2>
                <a href="{{ Locale::route('packages.index') }}" class="font-semibold text-brand">{{ __('Semua paket') }} →</a>
            </div>
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($packages as $package)
                    <x-package-card :package="$package" />
                @endforeach
            </div>
        </section>

        <section class="pt-12 pb-20">
            <div class="flex flex-wrap items-center justify-between gap-8 rounded-[32px] bg-ink p-8 md:p-12">
                <div class="flex max-w-xl flex-col gap-2.5">
                    <h2 class="text-3xl font-extrabold text-white md:text-[34px]">{{ __('Baca panduan sebelum berangkat') }}</h2>
                    <p class="leading-relaxed text-[#C5D0E3]">{{ __('Rute ke Togean, kuliner khas Palu, dan waktu terbaik berkunjung ke Sulawesi Tengah.') }}</p>
                </div>
                <a href="{{ Locale::route('posts.index') }}" class="tombol rounded-full bg-sun px-6 py-4 font-bold text-ink">{{ __('Buka panduan') }}</a>
            </div>
        </section>
    </div>
</x-layouts.app>
