@extends('layouts.portal')

@section('title', __('ui.profile'))
@section('page_title', __('ui.profile'))
@section('breadcrumb', __('ui.home') . ' / ' . __('ui.profile'))

@section('content')
    <section class="portal-page-stack max-w-5xl">
        <div class="portal-surface overflow-hidden">
            <div class="grid gap-0 lg:grid-cols-[280px_1fr]">
                <aside class="border-b border-slate-200 bg-slate-50/80 p-6 text-center lg:border-b-0 lg:border-e">
                    <div class="mx-auto grid size-28 place-items-center rounded-full bg-primary-700 text-4xl font-black text-white shadow-sm shadow-primary-900/25 ring-8 ring-white">
                        S
                    </div>
                    <h2 class="mt-5 text-2xl font-black leading-tight text-slate-950">{{ $user->name }}</h2>
                    <p class="mt-2 break-words text-sm font-semibold text-slate-500">{{ $user->address ?: '-' }}</p>
                    <p class="mt-5 rounded-lg border border-primary-100 bg-primary-50 px-3 py-3 text-sm font-black text-primary-800">{{ __('ui.profile_note') }}</p>
                </aside>

                <form method="POST" action="{{ route('profile.update') }}" class="p-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <p class="portal-section-kicker">{{ __('ui.profile') }}</p>
                        <h2 class="portal-section-title mt-1">{{ __('ui.profile') }}</h2>
                    </div>

                    <div class="mt-6 grid gap-5 md:grid-cols-2">
                        @foreach ([
                            ['label' => __('ui.user_name'), 'name' => 'name', 'value' => old('name', $user->name)],
                            ['label' => __('ui.national_id'), 'name' => 'national_id', 'value' => old('national_id', $user->national_id)],
                            ['label' => __('ui.mobile'), 'name' => 'phone', 'value' => old('phone', $user->phone)],
                            ['label' => __('ui.email'), 'name' => 'email', 'value' => old('email', $user->email)],
                            ['label' => __('ui.address'), 'name' => 'address', 'value' => old('address', $user->address), 'wide' => true],
                        ] as $field)
                            <label class="block {{ ($field['wide'] ?? false) ? 'md:col-span-2' : '' }}">
                                <span class="portal-label">{{ $field['label'] }}</span>
                                <input name="{{ $field['name'] }}" value="{{ $field['value'] }}" class="portal-field">
                            </label>
                        @endforeach
                    </div>

                    <div class="mt-6 flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-5">
                        <a href="{{ route('dashboard') }}" class="portal-btn-danger">{{ __('ui.cancel') }}</a>
                        <button class="portal-btn-primary">{{ __('ui.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
