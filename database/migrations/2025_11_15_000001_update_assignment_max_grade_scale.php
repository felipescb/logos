<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('assignments')
            ->where('max_grade', '>', 10)
            ->update(['max_grade' => 10]);

        $this->setDefault(10);
    }

    public function down(): void
    {
        $this->setDefault(100);
    }

    protected function setDefault(int $value): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE assignments MODIFY max_grade INT DEFAULT {$value}");
        } elseif ($driver === 'pgsql') {
            DB::statement("ALTER TABLE assignments ALTER COLUMN max_grade SET DEFAULT {$value}");
        } elseif ($driver === 'sqlite') {
            // SQLite doesn't support altering column defaults without rebuilding the table.
            // Since the application layer enforces the new defaults, we skip this step.
        }
    }
};

