@php
    $steps = [
        1 => ['label' => __('ui.step_type'), 'route' => 'bonds.create.type'],
        2 => ['label' => __('ui.step_details'), 'route' => 'bonds.create.details'],
        3 => ['label' => __('ui.step_issuer'), 'route' => 'bonds.create.issuer'],
        4 => ['label' => __('ui.step_verify'), 'route' => 'bonds.create.verification'],
        5 => ['label' => __('ui.step_review'), 'route' => 'bonds.create.review'],
    ];
@endphp

<div class="mb-6 grid gap-2 sm:grid-cols-2 xl:grid-cols-5">
    @foreach ($steps as $number => $step)
        <a href="{{ route($step['route']) }}" class="flex min-h-16 items-center gap-3 rounded-lg border px-3 py-3 text-sm font-bold transition {{ $current === $number ? 'border-primary-600 bg-primary-700 text-white shadow-sm shadow-primary-900/20' : ($current > $number ? 'border-primary-200 bg-primary-50 text-primary-800' : 'border-slate-200 bg-white text-slate-500 hover:border-primary-200 hover:text-primary-700') }}">
            <span class="grid size-8 shrink-0 place-items-center rounded-full text-xs font-black {{ $current >= $number ? 'bg-white text-primary-700' : 'bg-slate-100 text-slate-500' }}">{{ $current > $number ? '✓' : $number }}</span>
            <span class="leading-5">{{ $step['label'] }}</span>
        </a>
    @endforeach
</div>
