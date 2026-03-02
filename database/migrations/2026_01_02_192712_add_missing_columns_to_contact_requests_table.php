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
            // إضافة الأعمدة المفقودة
            if (!Schema::hasColumn('contact_requests', 'name')) {
                $table->string('name')->after('id');
            }
            if (!Schema::hasColumn('contact_requests', 'email')) {
                $table->string('email')->nullable()->after('name');
            }
            if (!Schema::hasColumn('contact_requests', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            if (!Schema::hasColumn('contact_requests', 'subject')) {
                $table->string('subject')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('contact_requests', 'message')) {
                $table->text('message')->after('subject');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_requests', function (Blueprint $table) {
            if (Schema::hasColumn('contact_requests', 'name')) {
                $table->dropColumn('name');
            }
            if (Schema::hasColumn('contact_requests', 'email')) {
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('contact_requests', 'phone')) {
                $table->dropColumn('phone');
            }
            if (Schema::hasColumn('contact_requests', 'subject')) {
                $table->dropColumn('subject');
            }
            if (Schema::hasColumn('contact_requests', 'message')) {
                $table->dropColumn('message');
            }
        });
    }
};
