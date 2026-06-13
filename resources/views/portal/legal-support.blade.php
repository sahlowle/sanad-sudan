@extends('layouts.portal')

@section('title', __('ui.legal_support'))
@section('page_title', __('ui.legal_support'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.legal_support'))

@section('content')
    <section class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <h2 class="text-xl font-black text-primary-800">{{ __('ui.legal_title') }}</h2>
        <div class="mt-5 grid gap-4 md:grid-cols-3">
            @foreach ([__('ui.under_review'), __('ui.approved'), __('ui.draft')] as $status)
                <article class="rounded-md border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-black text-slate-500">{{ __('ui.status') }}</p>
                    <p class="mt-2 text-lg font-black text-slate-950">{{ $status }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
