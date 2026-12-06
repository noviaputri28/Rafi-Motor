@props(['message' => 'Belum ada data.'])

<div {{ $attributes->merge(['class' => 'rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-10 text-center text-sm text-slate-500']) }}>
    {{ $message }}
</div>
