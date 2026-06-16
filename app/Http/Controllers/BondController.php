<?php

namespace App\Http\Controllers;

use App\Models\Bond;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class BondController extends Controller
{
    public function approval(Request $request): View
    {
        $user = auth()->user();

        $query = $user->issuedBonds()
            ->getQuery()
            ->with(['owner', 'issuer'])
            ->whereIn('status', ['pending_approval', 'needs_response']);

        return view('portal.bonds.approval', [
            'bonds' => $this->bondSearch($request, $query)
                ->latest()
                ->get(),
            'searchBy' => $request->string('search_by')->toString(),
            'search' => $request->string('search')->toString(),
        ]);
    }

    public function issued(Request $request): View
    {
        $user = auth()->user();

        $query = $user->issuedBonds()
            ->getQuery()
            ->with(['owner', 'issuer']);

        return view('portal.bonds.issued', [
            'bonds' => $this->bondSearch($request, $query)
                ->latest()
                ->get(),
            'searchBy' => $request->string('search_by')->toString(),
            'search' => $request->string('search')->toString(),
            'isCreatedView' => false,
        ]);
    }

    public function created(Request $request): View
    {
        $user = auth()->user();

        $query = $user->ownedBonds()
            ->getQuery()
            ->with(['owner', 'issuer']);

        return view('portal.bonds.issued', [
            'bonds' => $this->bondSearch($request, $query, 'issuer')
                ->latest()
                ->get(),
            'searchBy' => $request->string('search_by')->toString(),
            'search' => $request->string('search')->toString(),
            'isCreatedView' => true,
        ]);
    }

    public function approvalDetails(Bond $bond): View
    {
        abort_unless((int) $bond->issuer_user_id === auth()->id(), 403);

        return view('portal.bonds.approval-show', [
            'bond' => $bond->load(['owner', 'issuer']),
        ]);
    }

    public function approve(Bond $bond): RedirectResponse
    {
        abort_unless((int) $bond->issuer_user_id === auth()->id(), 403);

        $bond->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return redirect()->route('bonds.issued')->with('status', __('ui.bond_saved'));
    }

    public function markPaid(Bond $bond): RedirectResponse
    {
        abort_unless((int) $bond->owner_user_id === auth()->id(), 403);

        $bond->update(['status' => 'paid']);

        return back()->with('status', __('ui.bond_saved'));
    }

    public function createType(Request $request): View
    {
        if ($request->filled('type')) {
            session(['bond_wizard.type' => $request->string('type')->toString()]);
        }

        return view('portal.bonds.create.type', [
            'wizard' => $this->bondWizard(),
        ]);
    }

    public function createDetails(Request $request): View|RedirectResponse
    {
        if ($request->filled('type')) {
            session(['bond_wizard.type' => $request->string('type')->toString()]);
        }

        if (! session()->has('bond_wizard.type')) {
            return redirect()->route('bonds.create.type');
        }

        return view('portal.bonds.create.details', [
            'wizard' => $this->bondWizard(),
        ]);
    }

    public function storeDetails(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'issue_country' => ['required', 'string', 'max:100'],
            'payment_country' => ['required', 'string', 'max:100'],
            'issue_city' => ['nullable', 'string', 'max:100'],
            'payment_city' => ['nullable', 'string', 'max:100'],
            'approval_period_days' => ['required', 'integer', 'min:1', 'max:365'],
            'currency' => ['required', 'string', 'max:10'],
            'value' => ['required', 'numeric', 'min:1', 'max:999999999'],
            'due_type' => ['required', 'string', 'max:50'],
            'gregorian_due_date' => ['required', 'date'],
            'hijri_due_date' => ['nullable', 'string', 'max:30'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        session(['bond_wizard.details' => $validated]);

        return redirect()->route('bonds.create.issuer');
    }

    public function createIssuer(): View|RedirectResponse
    {
        if (! session()->has('bond_wizard.details')) {
            return redirect()->route('bonds.create.details');
        }

        return view('portal.bonds.create.issuer', [
            'wizard' => $this->bondWizard(),
        ]);
    }

    public function storeIssuer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'issuer_name' => ['required', 'string', 'max:255'],
            'issuer_national_id' => ['required', 'string', 'max:30'],
            'issuer_phone' => ['required', 'string', 'max:30'],
            'issuer_email' => ['nullable', 'email', 'max:255'],
        ]);

        session([
            'bond_wizard.issuer' => $validated,
        ]);

        return redirect()->route('bonds.create.review');
    }

    public function createReview(): View|RedirectResponse
    {
        if (! session()->has('bond_wizard.issuer')) {
            return redirect()->route('bonds.create.issuer');
        }

        return view('portal.bonds.create.review', [
            'wizard' => $this->bondWizard(),
        ]);
    }

    public function store(): RedirectResponse
    {
        $wizard = $this->bondWizard();

        if (! isset($wizard['type'], $wizard['details'], $wizard['issuer'])) {
            return redirect()->route('bonds.create.type');
        }

        $issuer = User::query()->firstOrCreate(
            ['national_id' => $wizard['issuer']['issuer_national_id']],
            [
                'name' => $wizard['issuer']['issuer_name'],
                'phone' => $wizard['issuer']['issuer_phone'],
                'email' => $wizard['issuer']['issuer_email'] ?: $wizard['issuer']['issuer_national_id'].'@example.test',
                'address' => null,
            ],
        );

        $issuer->update([
            'name' => $wizard['issuer']['issuer_name'],
            'phone' => $wizard['issuer']['issuer_phone'],
            'email' => $wizard['issuer']['issuer_email'] ?: $issuer->email,
        ]);

        $bondData = [
            ...$wizard['details'],
            'owner_user_id' => auth()->id(),
            'issuer_user_id' => $issuer->id,
            'bond_number' => $this->nextBondNumber(),
            'type' => $wizard['type'],
            'status' => 'pending_approval',
        ];

        if (Schema::hasColumn('bonds', 'creator_id')) {
            $bondData['creator_id'] = $bondData['owner_user_id'];
        }

        if (Schema::hasColumn('bonds', 'amount')) {
            $bondData['amount'] = $bondData['value'];
        }

        if (Schema::hasColumn('bonds', 'due_date_gregorian')) {
            $bondData['due_date_gregorian'] = $bondData['gregorian_due_date'];
        }

        if (Schema::hasColumn('bonds', 'due_date_hijri')) {
            $bondData['due_date_hijri'] = $bondData['hijri_due_date'];
        }

        Bond::query()->create($bondData);

        session()->forget('bond_wizard');

        return redirect()->route('bonds.issued')->with('status', __('ui.bond_saved'));
    }

    /**
     * @return array<string, mixed>
     */
    private function bondWizard(): array
    {
        $defaults = [
            'type' => 'individual',
            'details' => [
                'issue_country' => __('ui.saudi_arabia'),
                'payment_country' => __('ui.saudi_arabia'),
                'issue_city' => '',
                'payment_city' => '',
                'approval_period_days' => 7,
                'currency' => 'SAR',
                'value' => 1,
                'due_type' => 'fixed_date',
                'gregorian_due_date' => Carbon::today()->addMonth()->format('Y-m-d'),
                'hijri_due_date' => '1447/10/26',
                'reason' => '',
            ],
            'issuer' => [
                'issuer_name' => '',
                'issuer_national_id' => '',
                'issuer_phone' => '',
                'issuer_email' => '',
            ],
        ];

        return array_replace_recursive($defaults, session('bond_wizard', []));
    }

    private function nextBondNumber(): string
    {
        do {
            $number = now()->format('ymd').Str::padLeft((string) random_int(1, 99999999), 8, '0');
        } while (Bond::query()->where('bond_number', $number)->exists());

        return $number;
    }

    /**
     * @param  Builder<Bond>  $query
     * @return Builder<Bond>
     */
    private function bondSearch(Request $request, Builder $query, string $partyRelation = 'owner'): Builder
    {
        $search = $request->string('search')->trim()->toString();
        $searchBy = $request->string('search_by')->toString();

        if ($search === '') {
            return $query;
        }

        if ($searchBy === 'issuer') {
            return $query->whereHas($partyRelation, function ($partyQuery) use ($search): void {
                $partyQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('national_id', 'like', "%{$search}%");
            });
        }

        return $query->where('bond_number', 'like', "%{$search}%");
    }
}
