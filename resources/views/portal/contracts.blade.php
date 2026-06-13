@extends('layouts.portal')

@section('title', __('ui.contracts'))
@section('page_title', __('ui.contracts'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.contracts'))

@section('content')
    <section class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <h2 class="text-xl font-black text-primary-800">{{ __('ui.contracts_title') }}</h2>
        <div class="mt-5 space-y-3">
            @foreach (['CNT-2401', 'CNT-2402', 'CNT-2403'] as $contract)
                <article class="flex flex-col gap-3 rounded-md border border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="font-black text-slate-950">{{ $contract }}</p>
                        <p class="text-sm text-slate-500">{{ __('ui.company_name') }}</p>
                    </div>
                    <span class="w-fit rounded-full bg-amber-50 px-3 py-1 text-xs font-black text-amber-800">{{ __('ui.under_review') }}</span>
                </article>
            @endforeach
        </div>
    </section>
@endsection
