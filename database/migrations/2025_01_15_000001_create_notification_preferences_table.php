<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('notification_preferences')) {
            Schema::create('notification_preferences', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('notification_type'); // e.g., 'assignment_created', 'submission_graded'
                $table->string('channel'); // e.g., 'email', 'sms', 'push', 'database'
                $table->boolean('enabled')->default(true);
                $table->timestamps();

                // Ensure one preference per user/type/channel combination
                $table->unique(['user_id', 'notification_type', 'channel']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
    }
};
