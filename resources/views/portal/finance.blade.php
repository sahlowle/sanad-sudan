@extends('layouts.portal')

@section('title', __('ui.finance'))
@section('page_title', __('ui.finance'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.finance'))

@section('content')
    <section class="grid gap-4 lg:grid-cols-3">
        @foreach ([
            ['label' => __('ui.finance_title'), 'value' => '8,837.99 ' . __('ui.sar'), 'tone' => 'bg-primary-700'],
            ['label' => __('ui.deserved'), 'value' => '4,414.42 ' . __('ui.sar'), 'tone' => 'bg-indigo-700'],
            ['label' => __('ui.last_activity'), 'value' => '2026/04/14', 'tone' => 'bg-amber-600'],
        ] as $item)
            <article class="rounded-lg bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <span class="block h-2 w-16 rounded-full {{ $item['tone'] }}"></span>
                <p class="mt-5 text-sm font-black text-slate-500">{{ $item['label'] }}</p>
                <p class="mt-2 text-2xl font-black text-slate-950">{{ $item['value'] }}</p>
            </article>
        @endforeach
    </section>
@endsection
