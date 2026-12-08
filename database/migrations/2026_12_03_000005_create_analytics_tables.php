<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campus_id')->nullable()->constrained('campuses')->cascadeOnDelete();
            $table->string('session_id', 100)->index();
            $table->string('path', 255)->default('/');
            $table->string('ip_address', 45)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('region', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->timestamp('visited_at')->useCurrent()->index();
            $table->timestamps();
        });

        Schema::create('enquiry_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campus_id')->nullable()->constrained('campuses')->cascadeOnDelete();
            $table->string('page_path', 255)->default('/');
            $table->string('lead_source', 100)->default('Website');
            $table->string('grade', 20)->nullable();
            $table->string('utm_source', 100)->nullable();
            $table->string('utm_campaign', 150)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('country', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiry_logs');
        Schema::dropIfExists('site_visits');
    }
};
