<?php

namespace Database\Seeders;

use App\Models\Bond;
use App\Models\Contract;
use App\Models\LegalCase;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::query()->updateOrCreate(
            ['national_id' => '2611524188'],
            [
                'name' => 'سهيل المحجوب',
                'phone' => '0533952671',
                'address' => 'المملكة العربية السعودية',
                'email' => 'suheil@example.test',
            ],
        );

        $issuer = User::query()->updateOrCreate(
            ['national_id' => '1012345678'],
            [
                'name' => 'Nile Development Bank',
                'phone' => '0512340000',
                'address' => 'Sudan',
                'email' => 'issuer@example.test',
            ],
        );

        $approvedBondData = [
            'owner_user_id' => $issuer->id,
            'issuer_user_id' => $user->id,
            'type' => 'individual',
            'issue_country' => 'Saudi Arabia',
            'issue_city' => 'Riyadh',
            'payment_country' => 'Saudi Arabia',
            'payment_city' => 'Riyadh',
            'approval_period_days' => 7,
            'currency' => 'SAR',
            'value' => 4414.42,
            'due_type' => 'fixed_date',
            'gregorian_due_date' => '2026-04-14',
            'hijri_due_date' => '1447/10/26',
            'reason' => 'Commercial settlement',
            'status' => 'approved',
            'approved_at' => now(),
        ];

        $pendingBondData = [
            'owner_user_id' => $issuer->id,
            'issuer_user_id' => $user->id,
            'type' => 'individual',
            'issue_country' => 'Saudi Arabia',
            'issue_city' => 'Jeddah',
            'payment_country' => 'Saudi Arabia',
            'payment_city' => 'Riyadh',
            'approval_period_days' => 14,
            'currency' => 'SAR',
            'value' => 4423.57,
            'due_type' => 'fixed_date',
            'gregorian_due_date' => '2026-05-14',
            'hijri_due_date' => '1447/11/27',
            'reason' => 'Service invoice',
            'status' => 'needs_response',
            'approved_at' => null,
        ];

        if (Schema::hasColumn('bonds', 'creator_id')) {
            $approvedBondData['creator_id'] = $issuer->id;
            $pendingBondData['creator_id'] = $issuer->id;
        }

        if (Schema::hasColumn('bonds', 'amount')) {
            $approvedBondData['amount'] = $approvedBondData['value'];
            $pendingBondData['amount'] = $pendingBondData['value'];
        }

        if (Schema::hasColumn('bonds', 'due_date_gregorian')) {
            $approvedBondData['due_date_gregorian'] = $approvedBondData['gregorian_due_date'];
            $pendingBondData['due_date_gregorian'] = $pendingBondData['gregorian_due_date'];
        }

        if (Schema::hasColumn('bonds', 'due_date_hijri')) {
            $approvedBondData['due_date_hijri'] = $approvedBondData['hijri_due_date'];
            $pendingBondData['due_date_hijri'] = $pendingBondData['hijri_due_date'];
        }

        $approvedBond = Bond::query()->updateOrCreate(
            ['bond_number' => '1014042626431605'],
            $approvedBondData,
        );

        Bond::query()->updateOrCreate(
            ['bond_number' => '1012042626378740'],
            $pendingBondData,
        );

        Contract::query()->updateOrCreate(
            ['contract_number' => 'CNT-2401'],
            [
                'user_id' => $user->id,
                'counterparty_name' => 'Nile Development Bank',
                'status' => 'under_review',
                'effective_date' => '2026-04-01',
                'value' => 50000,
            ],
        );

        $legalCaseData = [
            'user_id' => $user->id,
            'bond_id' => $approvedBond->id,
            'status' => 'under_review',
            'opened_on' => '2026-04-15',
            'notes' => 'Follow-up case for approved bond.',
        ];

        if (Schema::hasColumn('legal_cases', 'case_number')) {
            $legalCaseData['case_number'] = 'LEG-2401';
        }

        if (Schema::hasColumn('legal_cases', 'filed_on')) {
            $legalCaseData['filed_on'] = $legalCaseData['opened_on'];
        }

        LegalCase::query()->updateOrCreate(
            ['reference_number' => 'LEG-2401'],
            $legalCaseData,
        );
    }
}
