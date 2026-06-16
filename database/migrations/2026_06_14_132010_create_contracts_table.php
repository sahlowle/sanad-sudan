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
        if (Schema::hasTable('contracts')) {
            if (! Schema::hasColumn('contracts', 'value')) {
                Schema::table('contracts', function (Blueprint $table): void {
                    $table->decimal('value', 12, 2)->nullable()->after('status');
                });
            }

            if (! Schema::hasColumn('contracts', 'effective_date')) {
                Schema::table('contracts', function (Blueprint $table): void {
                    $table->date('effective_date')->nullable()->after('value');
                });
            }

            if (Schema::hasColumn('contracts', 'amount')) {
                DB::table('contracts')->whereNull('value')->update(['value' => DB::raw('amount')]);
            }

            if (Schema::hasColumn('contracts', 'starts_on')) {
                DB::table('contracts')->whereNull('effective_date')->update(['effective_date' => DB::raw('starts_on')]);
            }

            return;
        }

        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('contract_number')->unique();
            $table->string('counterparty_name');
            $table->string('status')->default('under_review');
            $table->date('effective_date')->nullable();
            $table->decimal('value', 12, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
