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
        Schema::table('users', function (Blueprint $table) {
            // Check if column already exists
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username')->unique()->after('name');
            } else {
                // Just add unique index if column exists
                $table->unique('username');
            }
        });

        // Update any null/empty usernames
        DB::statement("UPDATE users SET username = CONCAT('user_', id) WHERE username IS NULL OR username = ''");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('username');
        });
    }
};
