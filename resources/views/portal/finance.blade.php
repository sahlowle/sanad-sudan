@extends('layouts.portal')

@section('title', __('ui.finance'))
@section('page_title', __('ui.finance'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.finance'))

@section('content')
    <section class="portal-page-stack">
        <div class="grid gap-4 lg:grid-cols-3">
            @foreach ([
                ['label' => __('ui.finance_title'), 'value' => number_format($total, 2) . ' ' . __('ui.sar'), 'tone' => 'bg-primary-700', 'badge' => 'bg-primary-50 text-primary-800 ring-primary-100'],
                ['label' => __('ui.deserved'), 'value' => number_format($deserved, 2) . ' ' . __('ui.sar'), 'tone' => 'bg-emerald-600', 'badge' => 'bg-emerald-50 text-emerald-800 ring-emerald-100'],
                ['label' => __('ui.last_activity'), 'value' => $lastActivity ? $lastActivity->format('Y/m/d') : '-', 'tone' => 'bg-amber-600', 'badge' => 'bg-amber-50 text-amber-800 ring-amber-100'],
            ] as $item)
                <article class="portal-stat-card">
                    <div class="flex items-center justify-between gap-3">
                        <span class="portal-pill {{ $item['badge'] }}">{{ __('ui.finance') }}</span>
                        <span class="h-10 w-1.5 rounded-full {{ $item['tone'] }}"></span>
                    </div>
                    <p class="mt-6 text-sm font-black text-slate-500">{{ $item['label'] }}</p>
                    <p class="mt-3 break-words text-3xl font-black leading-tight text-slate-950">{{ $item['value'] }}</p>
                </article>
            @endforeach
        </div>

        <div class="portal-surface overflow-hidden">
            <div class="portal-panel-heading">
                <div>
                    <p class="portal-section-kicker">{{ __('ui.finance') }}</p>
                    <h2 class="portal-section-title mt-1">{{ __('ui.portfolio_summary') }}</h2>
                </div>
            </div>
            <div class="grid gap-4 p-5 md:grid-cols-2">
                <div class="portal-data-card">
                    <p class="text-xs font-black uppercase text-slate-500">{{ __('ui.total') }}</p>
                    <p class="mt-3 text-2xl font-black text-slate-950">{{ number_format($total, 2) }} {{ __('ui.sar') }}</p>
                </div>
                <div class="portal-data-card">
                    <p class="text-xs font-black uppercase text-slate-500">{{ __('ui.deserved') }}</p>
                    <p class="mt-3 text-2xl font-black text-slate-950">{{ number_format($deserved, 2) }} {{ __('ui.sar') }}</p>
                </div>
            </div>
        </div>
    </section>
@endsection
