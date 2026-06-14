@extends('layouts.portal')

@section('title', __('ui.legal_support'))
@section('page_title', __('ui.legal_support'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.legal_support'))

@section('content')
    <section class="portal-surface p-6">
        <div>
            <p class="portal-section-kicker">{{ __('ui.legal_support') }}</p>
            <h2 class="portal-section-title">{{ __('ui.legal_title') }}</h2>
        </div>

        <div class="mt-5 grid gap-4 md:grid-cols-3">
            @foreach ([
                ['status' => __('ui.under_review'), 'tone' => 'bg-amber-50 text-amber-800'],
                ['status' => __('ui.approved'), 'tone' => 'bg-emerald-50 text-emerald-800'],
                ['status' => __('ui.draft'), 'tone' => 'bg-slate-100 text-slate-700'],
            ] as $item)
                <article class="rounded-lg border border-slate-200 bg-slate-50/70 p-4">
                    <p class="text-sm font-black text-slate-500">{{ __('ui.status') }}</p>
                    <span class="portal-pill mt-3 {{ $item['tone'] }}">{{ $item['status'] }}</span>
                </article>
            @endforeach
        </div>
    </section>
@endsection
