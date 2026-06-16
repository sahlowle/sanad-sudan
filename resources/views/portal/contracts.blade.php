@extends('layouts.portal')

@section('title', __('ui.contracts'))
@section('page_title', __('ui.contracts'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.contracts'))

@section('content')
    <section class="portal-page-stack">
        <div class="portal-surface overflow-hidden">
            <div class="portal-panel-heading">
                <div>
                    <p class="portal-section-kicker">{{ __('ui.contracts') }}</p>
                    <h2 class="portal-section-title mt-1">{{ __('ui.contracts_title') }}</h2>
                </div>
                <span class="portal-pill bg-amber-50 text-amber-800 ring-amber-100">{{ $contracts->count() }} {{ __('ui.contracts') }}</span>
            </div>

            <div class="space-y-3 p-5">
                @forelse ($contracts as $contract)
                    <article class="flex flex-col gap-4 rounded-lg border border-slate-200 bg-slate-50/80 p-4 transition hover:border-primary-200 hover:bg-white sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <p class="truncate font-black text-slate-950">{{ $contract->contract_number }}</p>
                            <p class="mt-1 truncate text-sm font-semibold text-slate-500">{{ $contract->counterparty_name }}</p>
                        </div>
                        <span class="portal-pill bg-amber-50 text-amber-800 ring-amber-100">{{ __("ui.{$contract->status}") }}</span>
                    </article>
                @empty
                    <div class="portal-empty-state">
                        <p class="text-sm font-black text-slate-800">{{ __('ui.no_bonds') }}</p>
                        <p class="mt-1 text-xs font-semibold text-slate-500">{{ __('ui.contracts') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
