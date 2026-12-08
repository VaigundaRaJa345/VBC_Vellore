<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campuses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('domain')->nullable();
            $table->string('preferred_campus_value')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('admin')->after('password');
            $table->foreignId('campus_id')->nullable()->after('role')->constrained('campuses')->nullOnDelete();
        });

        foreach (['achievements', 'disclosure_items', 'gallery_items', 'event_popups'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->foreignId('campus_id')->nullable()->after('id')->constrained('campuses')->cascadeOnDelete();
            });
        }

        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropUnique(['key']);
            $table->foreignId('campus_id')->nullable()->after('id')->constrained('campuses')->cascadeOnDelete();
            $table->unique(['campus_id', 'key']);
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropUnique(['campus_id', 'key']);
            $table->dropConstrainedForeignId('campus_id');
            $table->unique('key');
        });

        foreach (['achievements', 'disclosure_items', 'gallery_items', 'event_popups'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropConstrainedForeignId('campus_id');
            });
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('campus_id');
            $table->dropColumn('role');
        });

        Schema::dropIfExists('campuses');
    }
};
