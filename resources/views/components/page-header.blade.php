@props(['title', 'subtitle' => null])
<div class="relative overflow-hidden mb-8 rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-violet-900 p-6 sm:p-8 shadow-xl">
    <div class="absolute top-0 right-0 -mr-24 -mt-24 w-72 h-72 bg-emerald-400 opacity-20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-72 h-72 bg-violet-400 opacity-20 rounded-full blur-3xl"></div>

    <div class="relative z-10 flex flex-wrap items-center justify-between gap-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">{{ $title }}</h1>
            @if($subtitle)
                <p class="text-emerald-100/80 mt-1 font-medium">{{ $subtitle }}</p>
            @endif
        </div>
        @isset($actions)
            <div class="flex flex-wrap items-center gap-3">{{ $actions }}</div>
        @endisset
    </div>
</div>