<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->decimal('grade_decimal', 4, 1)->nullable()->after('grade');
        });

        DB::table('submissions')
            ->whereNotNull('grade')
            ->update([
                'grade_decimal' => DB::raw('grade'),
            ]);

        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn('grade');
        });

        Schema::table('submissions', function (Blueprint $table) {
            $table->renameColumn('grade_decimal', 'grade');
        });
    }

    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->integer('grade_int')->nullable()->after('grade');
        });

        DB::table('submissions')
            ->whereNotNull('grade')
            ->update([
                'grade_int' => DB::raw('grade'),
            ]);

        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn('grade');
        });

        Schema::table('submissions', function (Blueprint $table) {
            $table->renameColumn('grade_int', 'grade');
        });
    }
};
