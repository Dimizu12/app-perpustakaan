<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return;
        }

        // Trigram indexes make the contains-search used by the async lookups indexable.
        DB::statement('CREATE EXTENSION IF NOT EXISTS pg_trgm');

        foreach ($this->indexes() as $sql) {
            DB::statement($sql);
        }
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return;
        }

        foreach (array_keys($this->indexes()) as $name) {
            DB::statement('DROP INDEX IF EXISTS "'.$name.'"');
        }
    }

    private function indexes(): array
    {
        return [
            'books_title_trgm_idx' => 'CREATE INDEX IF NOT EXISTS books_title_trgm_idx ON books USING gin (LOWER(title) gin_trgm_ops)',
            'books_writer_trgm_idx' => 'CREATE INDEX IF NOT EXISTS books_writer_trgm_idx ON books USING gin (LOWER(writer) gin_trgm_ops)',
            'books_publisher_trgm_idx' => 'CREATE INDEX IF NOT EXISTS books_publisher_trgm_idx ON books USING gin (LOWER(publisher) gin_trgm_ops)',
            'books_isbn_trgm_idx' => 'CREATE INDEX IF NOT EXISTS books_isbn_trgm_idx ON books USING gin (LOWER(isbn) gin_trgm_ops)',
            'members_name_trgm_idx' => 'CREATE INDEX IF NOT EXISTS members_name_trgm_idx ON members USING gin (LOWER(name) gin_trgm_ops)',
            'members_nim_trgm_idx' => 'CREATE INDEX IF NOT EXISTS members_nim_trgm_idx ON members USING gin (LOWER(nim) gin_trgm_ops)',
            'members_email_trgm_idx' => 'CREATE INDEX IF NOT EXISTS members_email_trgm_idx ON members USING gin (LOWER(email) gin_trgm_ops)',
            'users_name_trgm_idx' => 'CREATE INDEX IF NOT EXISTS users_name_trgm_idx ON users USING gin (LOWER(name) gin_trgm_ops)',
            'users_email_trgm_idx' => 'CREATE INDEX IF NOT EXISTS users_email_trgm_idx ON users USING gin (LOWER(email) gin_trgm_ops)',
            'books_category_id_idx' => 'CREATE INDEX IF NOT EXISTS books_category_id_idx ON books (category_id)',
            'books_stock_idx' => 'CREATE INDEX IF NOT EXISTS books_stock_idx ON books (stock)',
            'members_status_idx' => 'CREATE INDEX IF NOT EXISTS members_status_idx ON members (status)',
            'loans_member_id_idx' => 'CREATE INDEX IF NOT EXISTS loans_member_id_idx ON loans (member_id)',
            'loans_user_id_idx' => 'CREATE INDEX IF NOT EXISTS loans_user_id_idx ON loans (user_id)',
            'loans_status_idx' => 'CREATE INDEX IF NOT EXISTS loans_status_idx ON loans (status)',
            'loans_loan_date_idx' => 'CREATE INDEX IF NOT EXISTS loans_loan_date_idx ON loans (loan_date)',
            'loans_return_date_idx' => 'CREATE INDEX IF NOT EXISTS loans_return_date_idx ON loans (return_date)',
            'loans_date_returned_idx' => 'CREATE INDEX IF NOT EXISTS loans_date_returned_idx ON loans (date_returned)',
            'loan_items_book_id_idx' => 'CREATE INDEX IF NOT EXISTS loan_items_book_id_idx ON loan_items (book_id)',
        ];
    }
};
