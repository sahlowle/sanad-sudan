<footer class="border-t border-slate-200/80 bg-white/80 px-4 py-5 sm:px-6 lg:px-8">
    <div class="flex flex-col gap-3 text-sm font-semibold text-slate-500 sm:flex-row sm:items-center sm:justify-between">
        <p>{{ __('ui.app_name') }} &copy; 2026</p>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('dashboard') }}" class="transition hover:text-primary-700">{{ __('ui.home') }}</a>
            <a href="{{ route('bonds.approval') }}" class="transition hover:text-primary-700">{{ __('ui.executive_bonds') }}</a>
            <a href="{{ route('legal-support') }}" class="transition hover:text-primary-700">{{ __('ui.faq') }}</a>
            <a href="{{ route('contracts') }}" class="transition hover:text-primary-700">{{ __('ui.contact') }}</a>
        </div>
    </div>
</footer>
