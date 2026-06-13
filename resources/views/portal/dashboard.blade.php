@extends('layouts.portal')

@section('title', __('ui.dashboard'))
@section('page_title', __('ui.dashboard'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.dashboard'))

@section('content')
    <div class="space-y-6">
        <section class="grid gap-4 xl:grid-cols-[1fr_1.4fr]">
            <div class="rounded-lg bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <p class="text-sm font-bold text-slate-400">{{ __('ui.portfolio_summary') }}</p>
                <h2 class="mt-2 text-2xl font-black text-slate-900">{{ __('ui.user_name') }}</h2>
                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-md bg-slate-50 p-4">
                        <p class="text-xs font-bold text-slate-500">{{ __('ui.national_id') }}</p>
                        <p class="mt-1 text-lg font-black">2611524188</p>
                    </div>
                    <div class="rounded-md bg-slate-50 p-4">
                        <p class="text-xs font-bold text-slate-500">{{ __('ui.mobile') }}</p>
                        <p class="mt-1 text-lg font-black">0533952671</p>
                    </div>
                    <div class="rounded-md bg-slate-50 p-4 sm:col-span-2">
                        <p class="text-xs font-bold text-slate-500">{{ __('ui.country') }}</p>
                        <p class="mt-1 text-lg font-black">{{ __('ui.saudi_arabia') }}</p>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['label' => __('ui.open_bonds'), 'value' => '0', 'unit' => __('ui.bond'), 'color' => 'bg-primary-700'],
                    ['label' => __('ui.paid_bonds'), 'value' => '1', 'unit' => __('ui.bond'), 'color' => 'bg-sky-700'],
                    ['label' => __('ui.open_value'), 'value' => '0', 'unit' => __('ui.sar'), 'color' => 'bg-indigo-700'],
                    ['label' => __('ui.paid_value'), 'value' => '4,414', 'unit' => __('ui.sar'), 'color' => 'bg-amber-600'],
                ] as $card)
                    <article class="overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
                        <div class="h-2 {{ $card['color'] }}"></div>
                        <div class="p-5">
                            <p class="text-sm font-bold text-slate-500">{{ $card['label'] }}</p>
                            <p class="mt-5 text-4xl font-black text-slate-950">{{ $card['value'] }}</p>
                            <p class="mt-1 text-sm font-bold text-slate-500">{{ $card['unit'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="grid gap-4 lg:grid-cols-[1fr_300px]">
            <div class="rounded-lg bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <h2 class="text-lg font-black text-primary-800">{{ __('ui.status_chart') }}</h2>
                    <a href="{{ route('bonds.issued') }}" class="text-sm font-bold text-primary-700 hover:text-primary-900">{{ __('ui.view_here') }}</a>
                </div>
                <div class="mt-8 flex h-80 items-end gap-4 border-b border-slate-200 bg-[linear-gradient(to_right,#e2e8f0_1px,transparent_1px),linear-gradient(to_bottom,#e2e8f0_1px,transparent_1px)] bg-[size:120px_80px] px-6">
                    <div class="h-16 flex-1 rounded-t-md bg-primary-200"></div>
                    <div class="h-44 flex-1 rounded-t-md bg-amber-200"></div>
                    <div class="h-28 flex-1 rounded-t-md bg-sky-200"></div>
                    <div class="h-60 flex-1 rounded-t-md bg-primary-600"></div>
                    <div class="h-24 flex-1 rounded-t-md bg-indigo-200"></div>
                </div>
            </div>

            <aside class="rounded-lg bg-slate-900 p-5 text-white shadow-sm">
                <p class="text-sm font-bold text-amber-200">{{ __('ui.free_package') }}</p>
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="rounded-md bg-white/10 p-4 text-center">
                        <p class="text-xs font-bold text-slate-300">{{ __('ui.used') }}</p>
                        <p class="mt-2 text-4xl font-black">0</p>
                        <p class="text-xs text-slate-300">{{ __('ui.bond') }}</p>
                    </div>
                    <div class="rounded-md bg-white/10 p-4 text-center">
                        <p class="text-xs font-bold text-slate-300">{{ __('ui.remaining') }}</p>
                        <p class="mt-2 text-4xl font-black">3</p>
                        <p class="text-xs text-slate-300">{{ __('ui.bond') }}</p>
                    </div>
                </div>
                <a href="{{ route('bonds.create.type') }}" class="mt-5 flex items-center justify-center rounded-md bg-white px-4 py-3 text-sm font-black text-slate-950">{{ __('ui.create_bond') }}</a>
            </aside>
        </section>
    </div>
@endsection
