@props(['title', 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'mb-6 flex flex-wrap items-start justify-between gap-4']) }}>
    <div class="min-w-0">
        <div class="flex items-center gap-3">
            <span class="hidden h-7 w-1.5 rounded-full bg-gradient-to-b from-indigo-600 to-blue-500 sm:block" aria-hidden="true"></span>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-[26px] text-balance">{{ $title }}</h1>
        </div>
        @if ($subtitle)
            <p class="mt-1 text-sm text-slate-500 sm:pl-4.5">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="flex flex-wrap items-center gap-2.5">{{ $actions }}</div>
    @endisset
</div>
