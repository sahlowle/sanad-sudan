@extends('layouts.portal')

@section('title', __('ui.dashboard'))
@section('page_title', __('ui.dashboard'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.dashboard'))

@section('content')
    <div class="portal-page-stack">
        <section class="grid gap-5 xl:grid-cols-[0.9fr_1.4fr]">
            <div class="portal-surface overflow-hidden">
                <div class="portal-panel-heading">
                    <div>
                        <p class="portal-section-kicker">{{ __('ui.portfolio_summary') }}</p>
                        <h2 class="portal-section-title mt-1">{{ $user->name }}</h2>
                    </div>
                    <span class="portal-icon bg-primary-50 text-primary-700 ring-1 ring-primary-100">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 9a7 7 0 0 1 14 0" />
                        </svg>
                    </span>
                </div>

                <dl class="grid gap-3 p-5 sm:grid-cols-2">
                    @foreach ([
                        __('ui.national_id') => $user->national_id,
                        __('ui.mobile') => $user->phone ?: '-',
                        __('ui.address') => $user->address ?: '-',
                    ] as $label => $value)
                        <div class="portal-data-card {{ $loop->last ? 'sm:col-span-2' : '' }}">
                            <dt class="text-xs font-black uppercase text-slate-500">{{ $label }}</dt>
                            <dd class="mt-2 break-words text-base font-black text-slate-950">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['label' => __('ui.open_bonds'), 'value' => number_format($stats['open_bonds']), 'unit' => __('ui.bond'), 'tone' => 'bg-primary-700', 'surface' => 'bg-primary-50 text-primary-800 ring-primary-100'],
                    ['label' => __('ui.paid_bonds'), 'value' => number_format($stats['paid_bonds']), 'unit' => __('ui.bond'), 'tone' => 'bg-emerald-600', 'surface' => 'bg-emerald-50 text-emerald-800 ring-emerald-100'],
                    ['label' => __('ui.open_value'), 'value' => number_format($stats['open_value'], 2), 'unit' => __('ui.sar'), 'tone' => 'bg-sky-700', 'surface' => 'bg-sky-50 text-sky-800 ring-sky-100'],
                    ['label' => __('ui.paid_value'), 'value' => number_format($stats['paid_value'], 2), 'unit' => __('ui.sar'), 'tone' => 'bg-amber-600', 'surface' => 'bg-amber-50 text-amber-800 ring-amber-100'],
                ] as $card)
                    <article class="portal-stat-card">
                        <div class="flex items-center justify-between gap-3">
                            <span class="portal-pill {{ $card['surface'] }}">{{ $card['unit'] }}</span>
                            <span class="h-10 w-1.5 rounded-full {{ $card['tone'] }}"></span>
                        </div>
                        <p class="mt-6 text-sm font-black text-slate-500">{{ $card['label'] }}</p>
                        <p class="mt-3 break-words text-3xl font-black leading-none text-slate-950 xl:text-4xl">{{ $card['value'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="portal-surface overflow-hidden">
            <div class="portal-panel-heading">
                <div>
                    <p class="portal-section-kicker">{{ __('ui.status') }}</p>
                    <h2 class="portal-section-title mt-1">{{ __('ui.status_chart') }}</h2>
                </div>
            </div>
            <div class="grid gap-3 p-5 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ([
                    'draft' => 'bg-slate-100 text-slate-700 ring-slate-200',
                    'pending_approval' => 'bg-amber-50 text-amber-800 ring-amber-100',
                    'approved' => 'bg-emerald-50 text-emerald-800 ring-emerald-100',
                    'needs_response' => 'bg-sky-50 text-sky-800 ring-sky-100',
                    'paid' => 'bg-primary-50 text-primary-800 ring-primary-100',
                ] as $status => $tone)
                    <div class="portal-data-card">
                        <span class="portal-pill {{ $tone }}">{{ __("ui.{$status}") }}</span>
                        <p class="mt-4 text-3xl font-black text-slate-950">{{ $chart[$status] ?? 0 }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
