<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// is_admin is already included in 2024_01_01_000000_create_users_table.php
// This migration is kept only for environments that ran the users table before that change.
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'is_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_admin')->default(false)->after('email');
            });
        }
    }

    public function down(): void
    {
        // intentionally left empty — do not drop the column
    }
};
