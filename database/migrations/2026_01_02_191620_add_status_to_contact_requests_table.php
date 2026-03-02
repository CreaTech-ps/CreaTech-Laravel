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
        Schema::table('contact_requests', function (Blueprint $table) {
            // التحقق من وجود العمود قبل إضافته
            if (!Schema::hasColumn('contact_requests', 'status')) {
                $table->enum('status', ['new', 'read', 'replied', 'closed'])->default('new');
            }
            if (!Schema::hasColumn('contact_requests', 'read_at')) {
                $table->timestamp('read_at')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_requests', function (Blueprint $table) {
            if (Schema::hasColumn('contact_requests', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('contact_requests', 'read_at')) {
                $table->dropColumn('read_at');
            }
        });
    }
};
