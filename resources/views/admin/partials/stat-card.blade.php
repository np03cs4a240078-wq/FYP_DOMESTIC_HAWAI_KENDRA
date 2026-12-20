<div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex items-center gap-4">
    <div class="w-12 h-12 rounded-xl {{ $tone ?? 'bg-red-50 text-red-600' }} flex items-center justify-center text-lg shrink-0">
        <i class="fa-solid {{ $icon }}"></i>
    </div>
    <div class="min-w-0">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $label }}</div>
        <div class="text-2xl font-extrabold text-slate-900 tabular-nums">{{ $value }}</div>
        @isset($hint)
            <div class="text-xs text-slate-500">{{ $hint }}</div>
        @endisset
    </div>
</div>
