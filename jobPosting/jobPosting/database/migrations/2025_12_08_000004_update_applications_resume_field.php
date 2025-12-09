<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    // This migration is now a no-op since resume_path is already in the create applications migration
    public function up(): void
    {
        // Already handled by 2025_12_08_000003_create_applications_table
    }

    public function down(): void
    {
        // No rollback needed
    }
};
