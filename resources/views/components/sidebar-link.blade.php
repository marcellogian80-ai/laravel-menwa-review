@props(['active' => false, 'icon' => null])
<a {{ $attributes->merge([
        'class' => 'flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors '
            . ($active
                ? 'bg-emerald-600 text-white shadow'
                : 'text-emerald-100/80 hover:bg-white/10 hover:text-white')
    ]) }}>
    @if($icon)
        <i data-lucide="{{ $icon }}" class="w-4 h-4 shrink-0"></i>
    @endif
    <span class="truncate">{{ $slot }}</span>
</a>