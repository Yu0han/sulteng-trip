@props(['current' => 1])
<ol class="flex gap-1.5 text-xs font-extrabold" aria-label="{{ __('Langkah pemesanan') }}">
    @foreach ([__('Pilih'), __('Data & bayar'), __('Selesai')] as $index => $label)
        <li @class(['flex-1 rounded-full px-1 py-2 text-center', 'bg-brand text-white' => $index + 1 <= $current, 'bg-chip text-muted' => $index + 1 > $current]) @if ($index + 1 === $current) aria-current="step" @endif>{{ $index + 1 }} {{ $label }}</li>
    @endforeach
</ol>
