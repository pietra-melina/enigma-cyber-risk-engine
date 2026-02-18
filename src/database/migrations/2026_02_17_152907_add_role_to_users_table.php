<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Disabled duplicate migration. Role column is defined in
        // 2026_02_17_152847_add_role_to_users_table.php.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
