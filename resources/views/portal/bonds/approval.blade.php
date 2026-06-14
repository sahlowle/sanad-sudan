@extends('layouts.portal')

@section('title', __('ui.bonds'))
@section('page_title', __('ui.bonds'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.bonds') . ' / ' . __('ui.bonds_approval'))

@section('content')
    <section class="mx-auto max-w-6xl">
        @include('portal.bonds.partials.tabs')
        @include('portal.bonds.partials.search')

        <div class="portal-surface mt-6 overflow-hidden">
            <div class="overflow-x-auto">
                <div class="grid min-w-[900px] grid-cols-[1.3fr_0.7fr_1fr_1fr_1fr_1fr_90px] gap-4 border-b border-slate-200 bg-slate-50 px-5 py-4 text-xs font-black uppercase text-slate-500">
                    <span>{{ __('ui.issuer') }}</span>
                    <span>{{ __('ui.type') }}</span>
                    <span>{{ __('ui.bond_number') }}</span>
                    <span>{{ __('ui.due_date') }}</span>
                    <span>{{ __('ui.total') }}</span>
                    <span>{{ __('ui.status') }}</span>
                    <span></span>
                </div>
                <div class="min-w-[900px] px-5 py-6">
                    <div class="portal-empty-state">
                        <span class="grid size-12 place-items-center rounded-full bg-primary-50 text-lg font-black text-primary-700 ring-1 ring-primary-100">0</span>
                        <p class="mt-4 text-sm font-black text-slate-800">{{ __('ui.no_bonds') }}</p>
                        <p class="mt-1 text-xs font-semibold text-slate-500">{{ __('ui.bonds_approval') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
