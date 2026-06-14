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
                        <h2 class="mt-2 text-2xl font-black text-slate-950">{{ __('ui.user_name') }}</h2>
                    </div>
                    <span class="grid size-12 shrink-0 place-items-center rounded-lg bg-primary-50 text-lg font-black text-primary-700 ring-1 ring-primary-100">س</span>
                </div>

                <dl class="mt-6 grid gap-3 sm:grid-cols-2">
                    @foreach ([
                        __('ui.national_id') => '2611524188',
                        __('ui.mobile') => '0533952671',
                        __('ui.country') => __('ui.saudi_arabia'),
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
                    ['label' => __('ui.open_bonds'), 'value' => '0', 'unit' => __('ui.bond'), 'tone' => 'bg-primary-700', 'surface' => 'bg-primary-50 text-primary-800'],
                    ['label' => __('ui.paid_bonds'), 'value' => '1', 'unit' => __('ui.bond'), 'tone' => 'bg-emerald-600', 'surface' => 'bg-emerald-50 text-emerald-800'],
                    ['label' => __('ui.open_value'), 'value' => '0', 'unit' => __('ui.sar'), 'tone' => 'bg-sky-700', 'surface' => 'bg-sky-50 text-sky-800'],
                    ['label' => __('ui.paid_value'), 'value' => '4,414', 'unit' => __('ui.sar'), 'tone' => 'bg-amber-600', 'surface' => 'bg-amber-50 text-amber-800'],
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

        <section class="grid gap-5 lg:grid-cols-[1fr_320px]">
            <div class="portal-surface p-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="portal-section-kicker">{{ __('ui.executive_bonds') }}</p>
                        <h2 class="portal-section-title">{{ __('ui.status_chart') }}</h2>
                    </div>
                    <a href="{{ route('bonds.issued') }}" class="portal-btn-secondary px-4 py-2">{{ __('ui.view_here') }}</a>
                </div>

                <div class="mt-8 flex h-80 items-end gap-4 rounded-lg border border-slate-200 bg-[linear-gradient(to_right,#e2e8f0_1px,transparent_1px),linear-gradient(to_bottom,#e2e8f0_1px,transparent_1px)] bg-[size:120px_80px] px-5 pt-5">
                    @foreach ([
                        ['height' => 'h-16', 'color' => 'bg-primary-200'],
                        ['height' => 'h-44', 'color' => 'bg-amber-300'],
                        ['height' => 'h-28', 'color' => 'bg-sky-300'],
                        ['height' => 'h-60', 'color' => 'bg-primary-700'],
                        ['height' => 'h-24', 'color' => 'bg-emerald-300'],
                    ] as $bar)
                        <div class="flex flex-1 items-end">
                            <div class="{{ $bar['height'] }} w-full rounded-t-md {{ $bar['color'] }} shadow-sm"></div>
                        </div>
                    @endforeach
                </div>
            </div>

            <aside class="rounded-lg bg-slate-950 p-5 text-white shadow-sm shadow-slate-300">
                <p class="text-sm font-bold text-amber-200">{{ __('ui.free_package') }}</p>
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="rounded-lg border border-white/10 bg-white/10 p-4 text-center">
                        <p class="text-xs font-bold text-slate-300">{{ __('ui.used') }}</p>
                        <p class="mt-2 text-4xl font-black">0</p>
                        <p class="text-xs text-slate-300">{{ __('ui.bond') }}</p>
                    </div>
                    <div class="rounded-lg border border-white/10 bg-white/10 p-4 text-center">
                        <p class="text-xs font-bold text-slate-300">{{ __('ui.remaining') }}</p>
                        <p class="mt-2 text-4xl font-black">3</p>
                        <p class="text-xs text-slate-300">{{ __('ui.bond') }}</p>
                    </div>
                </div>
                <a href="{{ route('bonds.create.type') }}" class="mt-5 flex items-center justify-center rounded-md bg-white px-4 py-3 text-sm font-black text-slate-950 transition hover:bg-slate-100">{{ __('ui.create_bond') }}</a>
            </aside>
        </section>
    </div>
@endsection
