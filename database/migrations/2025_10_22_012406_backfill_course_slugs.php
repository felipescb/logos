<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Generate unique slugs for existing rows
        $courses = DB::table('courses')->select('id', 'name', 'slug')->get();
        $used = [];
        foreach ($courses as $c) {
            if (!empty($c->slug)) { $used[$c->slug] = true; continue; }
            $base = $c->name ? Str::slug($c->name) : 'curso';
            $slug = $base ?: ('curso-' . $c->id);
            $try = $slug;
            $i = 2;
            while (isset($used[$try]) || DB::table('courses')->where('slug', $try)->exists()) {
                $try = $slug . '-' . $i;
                $i++;
            }
            $used[$try] = true;
            DB::table('courses')->where('id', $c->id)->update(['slug' => $try]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op: keep slugs; if needed, set them to null
        // DB::table('courses')->update(['slug' => null]);
    }
};
