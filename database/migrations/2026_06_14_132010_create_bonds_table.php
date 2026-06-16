<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('bonds')) {
            if (! Schema::hasColumn('bonds', 'owner_user_id')) {
                Schema::table('bonds', function (Blueprint $table): void {
                    $table->unsignedBigInteger('owner_user_id')->nullable()->after('id');
                });
            }

            if (! Schema::hasColumn('bonds', 'issuer_user_id')) {
                Schema::table('bonds', function (Blueprint $table): void {
                    $table->unsignedBigInteger('issuer_user_id')->nullable()->after('owner_user_id');
                });
            }

            if (! Schema::hasColumn('bonds', 'value')) {
                Schema::table('bonds', function (Blueprint $table): void {
                    $table->decimal('value', 12, 2)->nullable()->after('currency');
                });
            }

            if (! Schema::hasColumn('bonds', 'gregorian_due_date')) {
                Schema::table('bonds', function (Blueprint $table): void {
                    $table->date('gregorian_due_date')->nullable()->after('due_type');
                });
            }

            if (! Schema::hasColumn('bonds', 'hijri_due_date')) {
                Schema::table('bonds', function (Blueprint $table): void {
                    $table->string('hijri_due_date')->nullable()->after('gregorian_due_date');
                });
            }

            if (Schema::hasColumn('bonds', 'creator_id')) {
                DB::table('bonds')->whereNull('owner_user_id')->update(['owner_user_id' => DB::raw('creator_id')]);
            }

            if (Schema::hasColumn('bonds', 'amount')) {
                DB::table('bonds')->whereNull('value')->update(['value' => DB::raw('amount')]);
            }

            if (Schema::hasColumn('bonds', 'due_date_gregorian')) {
                DB::table('bonds')->whereNull('gregorian_due_date')->update(['gregorian_due_date' => DB::raw('due_date_gregorian')]);
            }

            if (Schema::hasColumn('bonds', 'due_date_hijri')) {
                DB::table('bonds')->whereNull('hijri_due_date')->update(['hijri_due_date' => DB::raw('due_date_hijri')]);
            }

            return;
        }

        Schema::create('bonds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('issuer_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('bond_number')->unique();
            $table->string('type')->default('individual');
            $table->string('issue_country');
            $table->string('issue_city')->nullable();
            $table->string('payment_country');
            $table->string('payment_city')->nullable();
            $table->unsignedSmallInteger('approval_period_days')->default(7);
            $table->string('currency')->default('SAR');
            $table->decimal('value', 12, 2);
            $table->string('due_type')->default('fixed_date');
            $table->date('gregorian_due_date');
            $table->string('hijri_due_date')->nullable();
            $table->text('reason')->nullable();
            $table->string('status')->default('draft');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bonds');
    }
};
