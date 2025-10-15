<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update existing role column to allow 'librarian' role
        // The role column already exists, we just need to ensure it can accept 'librarian' value
        // Since it's a string column, no schema change needed
        // Just update the comment for clarity
        DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(255) DEFAULT 'member' COMMENT 'Role: admin, librarian, or member'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert the comment
        DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(255) DEFAULT 'member' COMMENT 'Role: admin or member'");
    }
};
