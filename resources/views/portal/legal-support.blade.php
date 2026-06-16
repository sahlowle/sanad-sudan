@extends('layouts.portal')

@section('title', __('ui.legal_support'))
@section('page_title', __('ui.legal_support'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.legal_support'))

@section('content')
    <section class="portal-page-stack">
        <div class="portal-surface overflow-hidden">
            <div class="portal-panel-heading">
                <div>
                    <p class="portal-section-kicker">{{ __('ui.legal_support') }}</p>
                    <h2 class="portal-section-title mt-1">{{ __('ui.legal_title') }}</h2>
                </div>
            </div>

            <div class="grid gap-4 p-5 md:grid-cols-3">
                @foreach ([
                    ['key' => 'under_review', 'status' => __('ui.under_review'), 'tone' => 'bg-amber-50 text-amber-800 ring-amber-100'],
                    ['key' => 'approved', 'status' => __('ui.approved'), 'tone' => 'bg-emerald-50 text-emerald-800 ring-emerald-100'],
                    ['key' => 'draft', 'status' => __('ui.draft'), 'tone' => 'bg-slate-100 text-slate-700 ring-slate-200'],
                ] as $item)
                    <article class="portal-data-card">
                        <span class="portal-pill {{ $item['tone'] }}">{{ $item['status'] }}</span>
                        <p class="mt-5 text-3xl font-black text-slate-950">{{ $statusCounts[$item['key']] ?? 0 }}</p>
                    </article>
                @endforeach
            </div>
        </div>

        <div class="space-y-3">
            @forelse ($legalCases as $case)
                <article class="portal-surface flex flex-col gap-4 p-5 transition hover:border-primary-200 hover:shadow-md sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <p class="truncate font-black text-slate-950">{{ $case->reference_number }}</p>
                        <p class="mt-1 truncate text-sm font-semibold text-slate-500">{{ $case->bond?->bond_number ?? __('ui.legal_support') }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="text-sm font-black text-slate-500">{{ $case->opened_on->format('Y/m/d') }}</span>
                        <span class="portal-pill bg-amber-50 text-amber-800 ring-amber-100">{{ __("ui.{$case->status}") }}</span>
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
