@extends('layouts.portal')

@section('title', __('ui.bonds'))
@section('page_title', __('ui.bonds'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.bonds') . ' / ' . __('ui.bonds_approval'))

@section('content')
    <section class="portal-page-stack">
        @include('portal.bonds.partials.tabs')
        @include('portal.bonds.partials.search')

        <div class="portal-surface mt-5 overflow-hidden">
            <div class="overflow-x-auto">
                <div class="grid min-w-[920px] grid-cols-[1.3fr_0.7fr_1fr_1fr_1fr_1fr_110px] gap-4 border-b border-slate-200 bg-slate-50/80 px-5 py-4 text-xs font-black uppercase text-slate-500">
                    <span>{{ __('ui.issuer') }}</span>
                    <span>{{ __('ui.type') }}</span>
                    <span>{{ __('ui.bond_number') }}</span>
                    <span>{{ __('ui.due_date') }}</span>
                    <span>{{ __('ui.total') }}</span>
                    <span>{{ __('ui.status') }}</span>
                    <span></span>
                </div>
                @forelse ($bonds as $bond)
                    <div class="grid min-w-[920px] grid-cols-[1.3fr_0.7fr_1fr_1fr_1fr_1fr_110px] items-center gap-4 border-b border-slate-100 px-5 py-4 text-sm text-slate-700 transition last:border-b-0 hover:bg-slate-50/80">
                        <span class="font-black text-slate-950">{{ $bond->owner->name }}</span>
                        <span class="font-semibold">{{ __("ui.{$bond->type}") }}</span>
                        <span class="font-mono text-slate-600">{{ $bond->bond_number }}</span>
                        <span class="font-semibold">{{ $bond->gregorian_due_date->format('Y/m/d') }}</span>
                        <span class="font-black text-primary-800">{{ number_format((float) $bond->value, 2) }} {{ __('ui.sar') }}</span>
                        <span class="portal-pill bg-amber-50 text-amber-800 ring-amber-100">{{ __("ui.{$bond->status}") }}</span>
                        <a href="{{ route('bonds.approval.show', $bond) }}" class="portal-btn-primary px-3 py-2">{{ __('ui.view_here') }}</a>
                    </div>
                @empty
                    <div class="min-w-[920px] px-5 py-6">
                        <div class="portal-empty-state">
                            <span class="grid size-12 place-items-center rounded-full bg-primary-50 text-lg font-black text-primary-700 ring-1 ring-primary-100">0</span>
                            <p class="mt-4 text-sm font-black text-slate-800">{{ __('ui.no_bonds') }}</p>
                            <p class="mt-1 text-xs font-semibold text-slate-500">{{ __('ui.bonds_approval') }}</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
