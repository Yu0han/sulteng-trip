@props(['package'])
@php($tone = $package->destinations->first()?->category?->slug ?? 'sky')
<article class="kotak flex flex-col gap-1 rounded-[28px] bg-cloud p-3">
    <x-picture :src="$package->cover" :alt="$package->title" :tone="$tone" class="aspect-[16/10] w-full rounded-[20px]" />
    <div class="flex flex-col gap-2.5 px-3 pb-3 pt-4">
        <span class="text-[13px] font-bold text-brand">{{ trans_choice(':count hari', $package->duration_days, ['count' => $package->duration_days]) }}@if ($package->destinations->isNotEmpty()) · {{ $package->destinations->first()->region?->name }}@endif</span>
        <h3 class="text-xl font-extrabold">{{ $package->title }}</h3>
        @if ($package->summary)
            <p class="text-[15px] leading-relaxed text-ink-soft">{{ $package->summary }}</p>
        @endif
        <div class="flex items-center justify-between pt-1">
            <div class="flex flex-col">
                <span class="text-xs text-muted">{{ __('Mulai dari') }}</span>
                <span class="text-lg font-extrabold">{{ App\Support\Locale::rupiah($package->price_per_person) }}</span>
            </div>
            <a href="{{ App\Support\Locale::route('packages.show', $package) }}" class="tombol rounded-full bg-sun px-5 py-3 text-sm font-bold text-ink">{{ __('Lihat detail') }}</a>
        </div>
    </div>
</article>
