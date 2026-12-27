<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * An earlier migration (2025_12_28_143107) already creates
     * vendor_compliance_profiles with only id and timestamps, so on a fresh
     * tenant database the table exists by the time this migration runs.
     * In that case, add the missing columns instead of skipping.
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
                // Use JSONB for Postgres and add GIN indexes for fast querying
                $table->jsonb('certifications')->nullable();
                $table->jsonb('additional_metadata')->nullable();
                $table->timestamps();

                $table->index('certifications', 'vendor_compliance_profiles_certifications_gin', 'gin');
                $table->index('additional_metadata', 'vendor_compliance_profiles_additional_metadata_gin', 'gin');
            });

            return;
        }

        $this->addMissingColumns();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_compliance_profiles');
    }

    private function addMissingColumns(): void
    {
        $missingVendorId = ! Schema::hasColumn('vendor_compliance_profiles', 'vendor_id');

        Schema::table('vendor_compliance_profiles', function (Blueprint $table) use ($missingVendorId) {
            if ($missingVendorId) {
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
};
