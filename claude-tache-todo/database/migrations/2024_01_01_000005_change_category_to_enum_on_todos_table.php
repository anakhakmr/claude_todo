<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // PostgreSQL requires an explicit USING cast to change column type
        DB::statement("
            ALTER TABLE todos
            ALTER COLUMN category TYPE VARCHAR(20)
            USING category::VARCHAR(20)
        ");

        DB::statement("
            ALTER TABLE todos
            ADD CONSTRAINT todos_category_check
            CHECK (category IN ('work','health','personal','study','other'))
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE todos
            DROP CONSTRAINT IF EXISTS todos_category_check
        ");
    }
};
