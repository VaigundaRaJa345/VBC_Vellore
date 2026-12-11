<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campuses', function (Blueprint $table) {
            $table->string('city', 120)->nullable()->after('slug');
            $table->string('state', 120)->nullable()->after('city');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->text('admin_password_encrypted')->nullable()->after('password');
        });

        Schema::create('admin_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('campus_id')->nullable()->constrained('campuses')->nullOnDelete();
            $table->string('action', 120);
            $table->text('details')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_activity_logs');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('admin_password_encrypted');
        });

        Schema::table('campuses', function (Blueprint $table) {
            $table->dropColumn(['city', 'state']);
        });
    }
};
