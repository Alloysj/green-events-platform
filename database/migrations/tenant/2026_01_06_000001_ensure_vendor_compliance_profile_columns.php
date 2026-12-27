<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ensure vendor_compliance_profiles has its domain columns.
     *
     * Tenants that already ran 2026_01_05_000001 before it learned to add
     * missing columns still have the stub table (id + timestamps only).
     * This migration adds any columns that are still absent, and is a no-op
     * when the schema is already complete.
     */
    public function up(): void
    {
        if (! Schema::hasTable('vendor_compliance_profiles')) {
            Schema::create('vendor_compliance_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('vendor_id')->unique()->constrained('vendors')->cascadeOnDelete();
                $table->string('packaging_policy')->nullable();
                $table->boolean('reusable_options')->default(false);
                $table->text('reusable_options_notes')->nullable();
                $table->string('waste_handling_capability')->nullable();
                $table->decimal('distance_km', 8, 2)->nullable();
                $table->jsonb('certifications')->nullable();
                $table->jsonb('additional_metadata')->nullable();
                $table->timestamps();
            });

            return;
        }

        Schema::table('vendor_compliance_profiles', function (Blueprint $table) {
            if (! Schema::hasColumn('vendor_compliance_profiles', 'vendor_id')) {
                $table->foreignId('vendor_id')->nullable()->unique()->constrained('vendors')->cascadeOnDelete();
            }
            if (! Schema::hasColumn('vendor_compliance_profiles', 'packaging_policy')) {
                $table->string('packaging_policy')->nullable();
            }
            if (! Schema::hasColumn('vendor_compliance_profiles', 'reusable_options')) {
                $table->boolean('reusable_options')->default(false);
            }
            if (! Schema::hasColumn('vendor_compliance_profiles', 'reusable_options_notes')) {
                $table->text('reusable_options_notes')->nullable();
            }
            if (! Schema::hasColumn('vendor_compliance_profiles', 'waste_handling_capability')) {
                $table->string('waste_handling_capability')->nullable();
            }
            if (! Schema::hasColumn('vendor_compliance_profiles', 'distance_km')) {
                $table->decimal('distance_km', 8, 2)->nullable();
            }
            if (! Schema::hasColumn('vendor_compliance_profiles', 'certifications')) {
                $table->jsonb('certifications')->nullable();
            }
            if (! Schema::hasColumn('vendor_compliance_profiles', 'additional_metadata')) {
                $table->jsonb('additional_metadata')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * Columns may have been created by an earlier migration, so they are left
     * in place rather than dropped.
     */
    public function down(): void
    {
        //
    }
};
