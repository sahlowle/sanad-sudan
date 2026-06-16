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
        if (Schema::hasTable('legal_cases')) {
            if (! Schema::hasColumn('legal_cases', 'reference_number')) {
                Schema::table('legal_cases', function (Blueprint $table): void {
                    $table->string('reference_number')->nullable()->after('bond_id');
                });
            }

            if (! Schema::hasColumn('legal_cases', 'opened_on')) {
                Schema::table('legal_cases', function (Blueprint $table): void {
                    $table->date('opened_on')->nullable()->after('status');
                });
            }

            if (Schema::hasColumn('legal_cases', 'case_number')) {
                DB::table('legal_cases')->whereNull('reference_number')->update(['reference_number' => DB::raw('case_number')]);
            }

            if (Schema::hasColumn('legal_cases', 'filed_on')) {
                DB::table('legal_cases')->whereNull('opened_on')->update(['opened_on' => DB::raw('filed_on')]);
            }

            return;
        }

        Schema::create('legal_cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bond_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reference_number')->unique();
            $table->string('status')->default('under_review');
            $table->date('opened_on');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_cases');
    }
};
