@extends('layouts.portal')

@section('title', __('ui.dashboard'))
@section('page_title', __('ui.dashboard'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.dashboard'))

@section('content')
    <div class="space-y-6">
        <section class="grid gap-5 xl:grid-cols-[0.85fr_1.45fr]">
            <div class="portal-surface p-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="portal-section-kicker">{{ __('ui.portfolio_summary') }}</p>
                        <h2 class="mt-2 text-2xl font-black text-slate-950">{{ $user->name }}</h2>
                    </div>
                    <span class="grid size-12 shrink-0 place-items-center rounded-lg bg-primary-50 text-lg font-black text-primary-700 ring-1 ring-primary-100">س</span>
                </div>

                <dl class="mt-6 grid gap-3 sm:grid-cols-2">
                    @foreach ([
                        __('ui.national_id') => $user->national_id,
                        __('ui.mobile') => $user->phone,
                        __('ui.address') => $user->address,
                    ] as $label => $value)
                        <div class="portal-muted-surface p-4 {{ $loop->last ? 'sm:col-span-2' : '' }}">
                            <dt class="text-xs font-bold text-slate-500">{{ $label }}</dt>
                            <dd class="mt-1 text-base font-black text-slate-950">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['label' => __('ui.open_bonds'), 'value' => number_format($stats['open_bonds']), 'unit' => __('ui.bond'), 'tone' => 'bg-primary-700', 'surface' => 'bg-primary-50 text-primary-800'],
                    ['label' => __('ui.paid_bonds'), 'value' => number_format($stats['paid_bonds']), 'unit' => __('ui.bond'), 'tone' => 'bg-emerald-600', 'surface' => 'bg-emerald-50 text-emerald-800'],
                    ['label' => __('ui.open_value'), 'value' => number_format($stats['open_value'], 2), 'unit' => __('ui.sar'), 'tone' => 'bg-sky-700', 'surface' => 'bg-sky-50 text-sky-800'],
                    ['label' => __('ui.paid_value'), 'value' => number_format($stats['paid_value'], 2), 'unit' => __('ui.sar'), 'tone' => 'bg-amber-600', 'surface' => 'bg-amber-50 text-amber-800'],
                ] as $card)
                    <article class="portal-stat-card">
                        <div class="flex items-center justify-between gap-3">
                            <span class="portal-pill {{ $card['surface'] }}">{{ $card['unit'] }}</span>
                            <span class="h-10 w-1.5 rounded-full {{ $card['tone'] }}"></span>
                        </div>
                        <p class="mt-6 text-sm font-bold text-slate-500">{{ $card['label'] }}</p>
                        <p class="mt-2 text-4xl font-black leading-none text-slate-950">{{ $card['value'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

    </div>
@endsection
