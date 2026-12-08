<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loan_items', function (Blueprint $table) {
            $table->unique(['loan_id', 'book_id']);
        });

        // SQLite cannot add CHECK constraints to an existing table; production uses PostgreSQL.
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE books ADD CONSTRAINT books_stock_non_negative CHECK (stock >= 0)');
        }
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE books DROP CONSTRAINT IF EXISTS books_stock_non_negative');
        }

        Schema::table('loan_items', function (Blueprint $table) {
            $table->dropUnique(['loan_id', 'book_id']);
        });
    }
};
