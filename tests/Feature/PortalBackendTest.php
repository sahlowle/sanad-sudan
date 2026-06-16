<?php

use App\Models\Bond;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

test('users table stores profile data without password columns', function () {
    expect(Schema::hasColumns('users', ['name', 'phone', 'national_id', 'address', 'email']))->toBeTrue()
        ->and(Schema::hasColumn('users', 'password'))->toBeFalse()
        ->and(Schema::hasColumn('users', 'remember_token'))->toBeFalse();
});

test('profile can be updated without authentication or password fields', function () {
    $user = User::factory()->create([
        'name' => 'Initial User',
        'national_id' => '2611524188',
        'email' => 'initial@example.test',
    ]);

    $response = $this->actingAs($user)->put(route('profile.update'), [
        'name' => 'Updated User',
        'phone' => '0500000000',
        'national_id' => '2611524188',
        'address' => 'Khartoum',
        'email' => 'updated@example.test',
    ]);

    $response->assertRedirect();

    $this->assertDatabaseHas('users', [
        'name' => 'Updated User',
        'phone' => '0500000000',
        'national_id' => '2611524188',
        'address' => 'Khartoum',
        'email' => 'updated@example.test',
    ]);
});

test('bond wizard stores a pending approval bond', function () {
    $user = User::factory()->create([
        'national_id' => '2611524188',
    ]);

    $this->actingAs($user)->get(route('bonds.create.details', ['type' => 'individual']))->assertOk();

    $this->post(route('bonds.create.details.store'), [
        'issue_country' => 'Saudi Arabia',
        'payment_country' => 'Saudi Arabia',
        'issue_city' => 'Riyadh',
        'payment_city' => 'Riyadh',
        'approval_period_days' => 7,
        'currency' => 'SAR',
        'value' => 1250.75,
        'due_type' => 'fixed_date',
        'gregorian_due_date' => '2026-12-01',
        'hijri_due_date' => '1448/06/21',
        'reason' => 'Service payment',
    ])->assertRedirect(route('bonds.create.issuer'));

    $this->post(route('bonds.create.issuer.store'), [
        'issuer_name' => 'Issuer Person',
        'issuer_national_id' => '1098765432',
        'issuer_phone' => '0512345678',
        'issuer_email' => 'issuer@example.test',
    ])->assertRedirect(route('bonds.create.review'));

    $this->post(route('bonds.create.store'))->assertRedirect(route('bonds.issued'));

    $bond = Bond::query()->first();

    expect($bond)->not->toBeNull()
        ->and($bond->status)->toBe('pending_approval')
        ->and((float) $bond->value)->toBe(1250.75);

    $this->assertDatabaseHas('users', [
        'name' => 'Issuer Person',
        'national_id' => '1098765432',
    ]);
});

test('issuer reviews bond details before approval', function () {
    $creator = User::factory()->create([
        'name' => 'Bond Creator',
        'national_id' => '2611524188',
    ]);
    $issuer = User::factory()->create([
        'name' => 'Bond Issuer',
        'national_id' => '1098765432',
    ]);
    $outsider = User::factory()->create([
        'national_id' => '1010101010',
    ]);

    $bond = Bond::factory()->create([
        'owner_user_id' => $creator->id,
        'issuer_user_id' => $issuer->id,
        'bond_number' => '26061600000001',
        'value' => 2500,
        'status' => 'pending_approval',
    ]);

    $this->actingAs($outsider)
        ->get(route('bonds.approval.show', $bond))
        ->assertForbidden();

    $this->actingAs($issuer)
        ->get(route('bonds.approval.show', $bond))
        ->assertOk()
        ->assertSee('26061600000001')
        ->assertSee('Bond Creator')
        ->assertSee('2,500.00');

    $this->actingAs($outsider)
        ->patch(route('bonds.approve', $bond))
        ->assertForbidden();

    $this->actingAs($issuer)
        ->patch(route('bonds.approve', $bond))
        ->assertRedirect(route('bonds.issued'));

    $this->assertDatabaseHas('bonds', [
        'id' => $bond->id,
        'status' => 'approved',
    ]);
});

test('only the bond creator can mark a bond paid', function () {
    $creator = User::factory()->create([
        'national_id' => '2611524188',
    ]);
    $issuer = User::factory()->create([
        'national_id' => '1098765432',
    ]);

    $bond = Bond::factory()->create([
        'owner_user_id' => $creator->id,
        'issuer_user_id' => $issuer->id,
        'status' => 'approved',
    ]);

    $this->actingAs($issuer)
        ->patch(route('bonds.paid', $bond))
        ->assertForbidden();

    $this->assertDatabaseHas('bonds', [
        'id' => $bond->id,
        'status' => 'approved',
    ]);

    $this->actingAs($creator)
        ->patch(route('bonds.paid', $bond))
        ->assertRedirect();

    $this->assertDatabaseHas('bonds', [
        'id' => $bond->id,
        'status' => 'paid',
    ]);
});

test('logout ends the session and redirects to login', function () {
    $user = User::factory()->create([
        'national_id' => '2611524188',
    ]);

    $response = $this
        ->actingAs($user)
        ->withSession(['bond_wizard' => ['type' => 'individual']])
        ->post(route('logout'));

    $response->assertRedirect(route('login'));

    $this->assertGuest();
    expect(session()->has('bond_wizard'))->toBeFalse();
});
