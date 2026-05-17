<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // These views will be recreated with normalized structure in a later migration
        // Skipping view creation to avoid issues with columns that will be moved
        // See: 2026_05_08_000000_recreate_views_with_normalized_structure.php
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS vw_appointment_summary');
        DB::statement('DROP VIEW IF EXISTS vw_doctor_performance');
        DB::statement('DROP VIEW IF EXISTS vw_patient_visit_history');
    }
};