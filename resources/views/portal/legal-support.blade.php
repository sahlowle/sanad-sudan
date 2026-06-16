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
                ['key' => 'under_review', 'status' => __('ui.under_review'), 'tone' => 'bg-amber-50 text-amber-800'],
                ['key' => 'approved', 'status' => __('ui.approved'), 'tone' => 'bg-emerald-50 text-emerald-800'],
                ['key' => 'draft', 'status' => __('ui.draft'), 'tone' => 'bg-slate-100 text-slate-700'],
            ] as $item)
                <article class="rounded-lg border border-slate-200 bg-slate-50/70 p-4">
                    <p class="text-sm font-black text-slate-500">{{ __('ui.status') }}</p>
                    <span class="portal-pill mt-3 {{ $item['tone'] }}">{{ $item['status'] }}</span>
                    <p class="mt-4 text-3xl font-black text-slate-950">{{ $statusCounts[$item['key']] ?? 0 }}</p>
                </article>
            @endforeach
        </div>

        <div class="mt-6 space-y-3">
            @forelse ($legalCases as $case)
                <article class="flex flex-col gap-3 rounded-lg border border-slate-200 bg-slate-50/70 p-4 transition hover:border-primary-200 hover:bg-white sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="font-black text-slate-950">{{ $case->reference_number }}</p>
                        <p class="text-sm font-semibold text-slate-500">{{ $case->bond?->bond_number ?? __('ui.legal_support') }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="text-sm font-bold text-slate-500">{{ $case->opened_on->format('Y/m/d') }}</span>
                        <span class="portal-pill bg-amber-50 text-amber-800">{{ __("ui.{$case->status}") }}</span>
                    </div>
                </article>
            @empty
                <div class="portal-empty-state">
                    <p class="text-sm font-black text-slate-800">{{ __('ui.no_bonds') }}</p>
                    <p class="mt-1 text-xs font-semibold text-slate-500">{{ __('ui.legal_support') }}</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
