@use('App\Support\Locale')
@php($tone = $package->destinations->first()?->category?->slug ?? 'sky')
<x-layouts.app :title="$package->title" :description="$package->summary">
    <div class="mx-auto flex max-w-7xl flex-col gap-7 px-6 pt-2 pb-20">
        <div class="flex flex-col gap-2.5">
            <nav class="text-sm font-semibold text-muted" aria-label="breadcrumb"><a href="{{ Locale::route('home') }}" class="text-brand">{{ __('Beranda') }}</a> / <a href="{{ Locale::route('packages.index') }}" class="text-brand">{{ __('Paket Tur') }}</a> / {{ $package->title }}</nav>
            <h1 class="muncul text-4xl font-extrabold tracking-tight md:text-[44px]">{{ $package->title }}</h1>
            <div class="flex flex-wrap gap-2 text-sm font-bold">
                @foreach ($package->destinations as $destination)
                    <a href="{{ Locale::route('destinations.show', $destination) }}" class="rounded-full bg-chip px-3 py-2 text-ink">{{ $destination->name }}</a>
                @endforeach
                <span class="rounded-full bg-chip px-3 py-2">{{ trans_choice(':count hari', $package->duration_days, ['count' => $package->duration_days]) }}</span>
                <span class="rounded-full bg-chip px-3 py-2">{{ __('Maks. :count orang', ['count' => $package->max_participants]) }}</span>
            </div>
        </div>

        @php($galleryDestinations = $package->destinations->take($package->destinations->count() >= 4 ? 4 : ($package->destinations->count() >= 2 ? 2 : 1)))
        <div @class([
            'grid auto-rows-[160px] grid-cols-2 gap-3 md:auto-rows-[210px]',
            'md:grid-cols-4' => $galleryDestinations->count() === 4,
            'md:grid-cols-3' => $galleryDestinations->count() < 4,
        ])>
            <x-picture :src="$package->cover" :alt="$package->title" :tone="$tone" class="col-span-2 row-span-2 h-full w-full rounded-[28px]" />
            @foreach ($galleryDestinations as $destination)
                <x-picture :src="$destination->cover" :alt="$destination->name" :tone="$destination->category?->slug ?? 'sky'" @class(['h-full w-full rounded-3xl', 'hidden md:flex md:row-span-2' => $galleryDestinations->count() === 1]) />
            @endforeach
        </div>

        <div class="flex flex-wrap items-start gap-8">
            <section x-data="{ tab: 'itinerary' }" class="flex min-w-0 flex-[999_1_560px] flex-col gap-5">
                @if ($package->summary)
                    <p class="text-[17px] leading-relaxed text-ink-soft">{{ $package->summary }}</p>
                @endif
                <div role="tablist" class="flex flex-wrap gap-2 self-start rounded-full bg-chip p-1.5">
                    @foreach (['itinerary' => __('Itinerary'), 'termasuk' => __('Termasuk'), 'ketentuan' => __('Ketentuan')] as $key => $label)
                        <button type="button" role="tab" @click="tab = '{{ $key }}'" :aria-selected="tab === '{{ $key }}'" :class="tab === '{{ $key }}' ? 'bg-white text-brand shadow-sm' : 'text-ink-soft'" class="min-h-11 rounded-full px-4.5 text-[15px] font-bold transition-colors">{{ $label }}</button>
                    @endforeach
                </div>

                <div x-show="tab === 'itinerary'" class="flex flex-col">
                    @forelse ($package->itineraryItems as $item)
                        <div class="flex gap-4.5">
                            <div class="flex flex-col items-center">
                                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand text-sm font-extrabold text-white">{{ __('H:day', ['day' => $item->day]) }}</span>
                                @unless ($loop->last)<span class="min-h-6 w-0.5 flex-1 bg-line"></span>@endunless
                            </div>
                            <div class="flex flex-col gap-1.5 pt-1.5 pb-7">
                                <span class="text-lg font-extrabold">{{ $item->title }}</span>
                                @if ($item->description)<span class="leading-relaxed text-ink-soft">{{ $item->description }}</span>@endif
                            </div>
                        </div>
                    @empty
                        <p class="text-ink-soft">{{ __('Itinerary akan segera diumumkan.') }}</p>
                    @endforelse
                </div>
                <div x-show="tab === 'termasuk'" x-cloak class="grid gap-5 sm:grid-cols-2">
                    <div class="flex flex-col gap-2.5 rounded-3xl bg-[#F0F8F3] p-6"><span class="text-[17px] font-extrabold text-[#1F6B3A]">{{ __('Termasuk') }}</span><span class="whitespace-pre-line leading-relaxed">{{ $package->includes }}</span></div>
                    <div class="flex flex-col gap-2.5 rounded-3xl bg-[#FDF2F2] p-6"><span class="text-[17px] font-extrabold text-[#9B2C2C]">{{ __('Tidak termasuk') }}</span><span class="whitespace-pre-line leading-relaxed">{{ $package->excludes }}</span></div>
                </div>
                <div x-show="tab === 'ketentuan'" x-cloak class="whitespace-pre-line rounded-3xl bg-cloud p-6 leading-relaxed text-ink-soft">{{ $package->terms }}</div>
            </section>

            <aside class="w-full rounded-[28px] p-6 shadow-[0_16px_48px_rgba(20,33,61,.12)] md:max-w-[420px] md:flex-1"
                   x-data="{ participants: {{ (int) old('participants', 2) }}, price: {{ $package->price_per_person }}, max: {{ $package->max_participants }} }">
                <form method="get" action="{{ Locale::route('bookings.create', $package) }}" class="flex flex-col gap-4">
                    <div class="flex flex-col">
                        <span class="text-[13px] text-muted">{{ __('Harga per orang') }}</span>
                        <span class="text-[28px] font-extrabold">{{ Locale::rupiah($package->price_per_person) }}</span>
                    </div>
                    @if ($schedules->isEmpty())
                        <p class="rounded-2xl bg-cloud p-4 text-sm text-ink-soft">{{ __('Belum ada jadwal keberangkatan yang tersedia. Hubungi kami lewat WhatsApp untuk tur kustom.') }}</p>
                    @else
                        <label class="flex flex-col gap-1.5 text-[13px] font-bold text-muted">{{ __('Tanggal keberangkatan') }}
                            <select name="schedule_id" required class="min-h-12 rounded-[14px] border border-line bg-white px-3 text-base font-semibold text-ink">
                                @foreach ($schedules as $schedule)
                                    <option value="{{ $schedule->id }}" @selected(old('schedule_id') == $schedule->id)>{{ $schedule->departure_date->locale(app()->getLocale())->translatedFormat('l, j F Y') }} · {{ __('sisa :count kursi', ['count' => $schedule->remainingQuota()]) }}</option>
                                @endforeach
                            </select>
                        </label>
                        <div class="flex items-center justify-between rounded-[14px] border border-line px-3 py-2.5">
                            <span class="text-[15px] font-bold">{{ __('Peserta') }}</span>
                            <div class="flex items-center gap-3">
                                <button type="button" @click="participants = Math.max(1, participants - 1)" aria-label="{{ __('Kurangi peserta') }}" class="h-10 w-10 rounded-full bg-chip text-xl font-bold">−</button>
                                <input type="number" name="participants" x-model.number="participants" min="1" :max="max" class="w-10 border-0 text-center text-lg font-extrabold" aria-label="{{ __('Jumlah peserta') }}">
                                <button type="button" @click="participants = Math.min(max, participants + 1)" aria-label="{{ __('Tambah peserta') }}" class="h-10 w-10 rounded-full bg-chip text-xl font-bold">+</button>
                            </div>
                        </div>
                        @error('participants')<p class="text-sm text-[#B42318]">{{ $message }}</p>@enderror
                        @error('schedule_id')<p class="text-sm text-[#B42318]">{{ $message }}</p>@enderror
                        <div class="flex justify-between border-t border-dashed border-line pt-3 text-[15px]">
                            <span class="text-muted">{{ __('Total') }}</span>
                            <span class="font-extrabold" x-text="'Rp ' + (participants * price).toLocaleString('id-ID')">{{ Locale::rupiah($package->price_per_person * 2) }}</span>
                        </div>
                        <button type="submit" class="tombol min-h-14 rounded-full bg-brand text-base font-extrabold text-white">{{ __('Pesan sekarang') }}</button>
                        <span class="text-center text-[13px] text-muted">{{ __('Belum dikenakan biaya pada langkah ini') }}</span>
                    @endif
                </form>
            </aside>
        </div>
    </div>
</x-layouts.app>
