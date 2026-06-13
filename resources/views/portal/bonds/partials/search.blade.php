<div class="mt-6 grid gap-3 rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200 md:grid-cols-[190px_1fr_auto_auto] md:items-end">
    <label class="block">
        <span class="text-sm font-bold text-slate-700">{{ __('ui.search_by') }}</span>
        <select class="mt-2 w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-primary-500 focus:ring-4 focus:ring-primary-100">
            <option>{{ __('ui.bond_number') }}</option>
            <option>{{ __('ui.issuer') }}</option>
        </select>
    </label>
    <label class="block">
        <span class="text-sm font-bold text-slate-700">{{ __('ui.search') }}</span>
        <input class="mt-2 w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-primary-500 focus:ring-4 focus:ring-primary-100" placeholder="{{ __('ui.search_here') }}">
    </label>
    <button class="rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:border-primary-300 hover:text-primary-700">{{ __('ui.search') }}</button>
    <button class="rounded-md px-4 py-2.5 text-sm font-bold text-rose-600 transition hover:bg-rose-50">{{ __('ui.clear') }}</button>
</div>
