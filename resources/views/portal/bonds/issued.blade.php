@extends('layouts.portal')

@section('title', $isCreatedView ? __('ui.bonds_created') : __('ui.bonds_issued'))
@section('page_title', __('ui.bonds'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.bonds') . ' / ' . ($isCreatedView ? __('ui.bonds_created') : __('ui.bonds_issued')))

@section('content')
    <section class="portal-page-stack">
        @include('portal.bonds.partials.tabs')
        @include('portal.bonds.partials.search')

        <div class="mt-5 space-y-3">
            @forelse ($bonds as $bond)
                @php
                    $counterparty = $isCreatedView ? $bond->issuer : $bond->owner;
                    $tone = match ($bond->status) {
                        'approved', 'paid' => 'bg-emerald-50 text-emerald-800 ring-emerald-100',
                        'needs_response', 'pending_approval' => 'bg-amber-50 text-amber-800 ring-amber-100',
                        default => 'bg-slate-100 text-slate-700 ring-slate-200',
                    };
                @endphp
                <article class="portal-surface grid gap-4 p-5 text-sm transition hover:border-primary-200 hover:shadow-md lg:grid-cols-[1.35fr_0.65fr_1fr_1fr_1fr_1fr_auto] lg:items-center">
                    <div class="min-w-0">
                        <p class="truncate font-black text-slate-950">{{ $counterparty?->name ?? __('ui.issuer') }}</p>
                        <p class="mt-1 truncate text-xs font-semibold text-slate-500">{{ $counterparty?->email ?? $bond->bond_number }}</p>
                    </div>
                    <p class="font-semibold text-slate-700">{{ __("ui.{$bond->type}") }}</p>
                    <p class="font-mono text-slate-600">{{ $bond->bond_number }}</p>
                    <p class="font-semibold text-slate-700">{{ $bond->gregorian_due_date->format('Y/m/d') }}</p>
                    <p class="font-black text-primary-800">{{ number_format((float) $bond->value, 2) }} {{ __('ui.sar') }}</p>
                    <span class="portal-pill {{ $tone }}">{{ __("ui.{$bond->status}") }}</span>
                    @if ($isCreatedView && $bond->status !== 'paid')
                        <form method="POST" action="{{ route('bonds.paid', $bond) }}">
                            @csrf
                            @method('PATCH')
                            <button class="portal-btn-secondary px-3 py-2">{{ __('ui.mark_paid') }}</button>
                        </form>
                    @elseif ($bond->status === 'paid')
                        <span class="portal-icon text-primary-700">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                        </span>
                    @else
                        <span class="text-xs font-black text-slate-400">-</span>
                    @endif
                </article>
            @empty
                <div class="portal-empty-state">
                    <span class="grid size-12 place-items-center rounded-full bg-primary-50 text-lg font-black text-primary-700 ring-1 ring-primary-100">0</span>
                    <p class="mt-4 text-sm font-black text-slate-800">{{ __('ui.no_bonds') }}</p>
                    <p class="mt-1 text-xs font-semibold text-slate-500">{{ $isCreatedView ? __('ui.bonds_created') : __('ui.bonds_issued') }}</p>
                </div>
            @endforelse
        </div>

        @if ($bonds->isNotEmpty())
            <div class="mt-8 flex justify-center gap-2">
                <span class="grid size-9 place-items-center rounded-lg bg-primary-700 font-black text-white shadow-sm shadow-primary-900/20">1</span>
            </div>
        @endif
    </section>
@endsection
