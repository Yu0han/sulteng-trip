@props(['destination'])
<a href="{{ App\Support\Locale::route('destinations.show', $destination) }}" class="kotak flex flex-col rounded-3xl bg-cloud p-2.5 text-ink">
    <div class="relative overflow-hidden rounded-2xl">
        <x-picture :src="$destination->cover" :alt="$destination->name" :tone="$destination->category->slug" class="aspect-[4/3] w-full" />
        <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-1.5 text-xs font-bold">{{ $destination->category->name }}</span>
    </div>
    <div class="flex items-center justify-between gap-2 px-2.5 pb-2.5 pt-3.5">
        <div class="flex flex-col gap-0.5">
            <span class="text-lg font-extrabold">{{ $destination->name }}</span>
            <span class="text-sm text-muted">{{ $destination->region->name }}</span>
        </div>
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-lg text-brand" aria-hidden="true">→</span>
    </div>
</a>
