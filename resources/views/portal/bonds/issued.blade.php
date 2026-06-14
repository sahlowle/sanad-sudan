@extends('layouts.portal')

@section('title', __('ui.bonds_issued'))
@section('page_title', __('ui.bonds'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.bonds') . ' / ' . __('ui.bonds_issued'))

@section('content')
    <section class="mx-auto max-w-6xl">
        @include('portal.bonds.partials.tabs')
        @include('portal.bonds.partials.search')

        <div class="mt-6 space-y-3">
            @foreach ([
                ['number' => '1014042626431605', 'total' => '4,414.42', 'due' => '4,414.42', 'status' => __('ui.approved'), 'tone' => 'bg-emerald-50 text-emerald-800 ring-emerald-100'],
                ['number' => '1012042626378740', 'total' => '4,423.57', 'due' => '0', 'status' => __('ui.needs_response'), 'tone' => 'bg-amber-50 text-amber-800 ring-amber-100'],
            ] as $bond)
                <article class="portal-surface grid gap-4 p-5 text-sm transition hover:border-primary-200 hover:shadow-md lg:grid-cols-[1.4fr_0.6fr_1fr_1fr_1fr_1fr_auto] lg:items-center">
                    <div>
                        <p class="font-black text-slate-900">{{ __('ui.bank_name') }}</p>
                        <p class="mt-1 text-xs font-semibold text-slate-500">{{ __('ui.company_name') }}</p>
                    </div>
                    <p class="font-semibold text-slate-700">{{ __('ui.individual') }}</p>
                    <p class="font-mono text-slate-600">{{ $bond['number'] }}</p>
                    <p class="font-semibold text-slate-700">2026/04/14</p>
                    <p class="font-black text-primary-800">{{ $bond['total'] }} {{ __('ui.sar') }}</p>
                    <span class="portal-pill ring-1 {{ $bond['tone'] }}">{{ $bond['status'] }}</span>
                    <button class="grid size-10 place-items-center rounded-md border border-slate-200 bg-white text-lg font-black leading-none text-slate-500 transition hover:border-primary-200 hover:bg-primary-50 hover:text-primary-800" aria-label="{{ __('ui.view_here') }}">...</button>
                </article>
            @endforeach
        </div>

        <div class="mt-8 flex justify-center gap-2">
            <span class="grid size-9 place-items-center rounded-md border border-slate-300 bg-white font-bold text-slate-600">1</span>
            <span class="grid size-9 place-items-center rounded-md bg-primary-700 font-bold text-white shadow-sm shadow-primary-900/20">2</span>
        </div>
    </section>
@endsection
