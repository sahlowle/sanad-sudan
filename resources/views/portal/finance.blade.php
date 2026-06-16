@extends('layouts.portal')

@section('title', __('ui.finance'))
@section('page_title', __('ui.finance'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.finance'))

@section('content')
    <section class="grid gap-4 lg:grid-cols-3">
        @foreach ([
            ['label' => __('ui.finance_title'), 'value' => number_format($total, 2) . ' ' . __('ui.sar'), 'tone' => 'bg-primary-700', 'badge' => 'bg-primary-50 text-primary-800'],
            ['label' => __('ui.deserved'), 'value' => number_format($deserved, 2) . ' ' . __('ui.sar'), 'tone' => 'bg-emerald-600', 'badge' => 'bg-emerald-50 text-emerald-800'],
            ['label' => __('ui.last_activity'), 'value' => $lastActivity ? $lastActivity->format('Y/m/d') : '-', 'tone' => 'bg-amber-600', 'badge' => 'bg-amber-50 text-amber-800'],
        ] as $item)
            <article class="portal-stat-card">
                <div class="flex items-center justify-between gap-3">
                    <span class="portal-pill {{ $item['badge'] }}">{{ __('ui.finance') }}</span>
                    <span class="h-10 w-1.5 rounded-full {{ $item['tone'] }}"></span>
                </div>
                <p class="mt-6 text-sm font-black text-slate-500">{{ $item['label'] }}</p>
                <p class="mt-2 text-2xl font-black text-slate-950">{{ $item['value'] }}</p>
            </article>
        @endforeach
    </section>
@endsection
