@extends('layouts.portal')

@section('title', __('ui.contracts'))
@section('page_title', __('ui.contracts'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.contracts'))

@section('content')
    <section class="portal-surface p-6">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="portal-section-kicker">{{ __('ui.contracts') }}</p>
                <h2 class="portal-section-title">{{ __('ui.contracts_title') }}</h2>
            </div>
            <span class="portal-pill bg-amber-50 text-amber-800">{{ __('ui.under_review') }}</span>
        </div>

        <div class="mt-5 space-y-3">
            @foreach (['CNT-2401', 'CNT-2402', 'CNT-2403'] as $contract)
                <article class="flex flex-col gap-3 rounded-lg border border-slate-200 bg-slate-50/70 p-4 transition hover:border-primary-200 hover:bg-white sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="font-black text-slate-950">{{ $contract }}</p>
                        <p class="text-sm font-semibold text-slate-500">{{ __('ui.company_name') }}</p>
                    </div>
                    <span class="portal-pill bg-amber-50 text-amber-800 ring-1 ring-amber-100">{{ __('ui.under_review') }}</span>
                </article>
            @endforeach
        </div>
    </section>
@endsection
