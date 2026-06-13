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
                ['number' => '1014042626431605', 'total' => '4,414.42', 'due' => '4,414.42', 'status' => __('ui.approved'), 'tone' => 'bg-primary-50 text-primary-800'],
                ['number' => '1012042626378740', 'total' => '4,423.57', 'due' => '0', 'status' => __('ui.needs_response'), 'tone' => 'bg-sky-50 text-sky-800'],
            ] as $bond)
                <article class="grid gap-4 rounded-lg bg-white p-5 text-sm shadow-sm ring-1 ring-slate-200 lg:grid-cols-[1.4fr_0.6fr_1fr_1fr_1fr_1fr_auto] lg:items-center">
                    <div>
                        <p class="font-black text-slate-900">{{ __('ui.bank_name') }}</p>
                        <p class="mt-1 text-slate-500">{{ __('ui.company_name') }}</p>
                    </div>
                    <p class="font-semibold text-slate-700">{{ __('ui.individual') }}</p>
                    <p class="font-mono text-slate-600">{{ $bond['number'] }}</p>
                    <p class="font-semibold text-slate-700">2026/04/14</p>
                    <p class="font-black text-primary-800">{{ $bond['total'] }} {{ __('ui.sar') }}</p>
                    <span class="w-fit rounded-full px-3 py-1 text-xs font-black {{ $bond['tone'] }}">{{ $bond['status'] }}</span>
                    <button class="rounded-md border border-slate-200 px-3 py-2 font-black text-slate-500">...</button>
                </article>
            @endforeach
        </div>

        <div class="mt-8 flex justify-center gap-2">
            <span class="grid size-9 place-items-center rounded-md border border-slate-300 bg-white font-bold">1</span>
            <span class="grid size-9 place-items-center rounded-md bg-primary-700 font-bold text-white">2</span>
        </div>
    </section>
@endsection
