<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->string('status', 30)->default('pending')->after('is_published'); // pending, approved, rejected
            $table->text('rejection_reason')->nullable()->after('status');
            $table->foreignId('reviewed_by')->nullable()->after('rejection_reason')->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            $table->json('gallery_images')->nullable()->after('featured_image_url');
            $table->string('video_path')->nullable()->after('gallery_images');
            $table->string('video_url', 500)->nullable()->after('video_path');
            $table->json('external_links')->nullable()->after('video_url');
        });
    }

    public function down(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reviewed_by');
            $table->dropColumn([
                'status',
                'rejection_reason',
                'reviewed_at',
                'gallery_images',
                'video_path',
                'video_url',
                'external_links',
            ]);
        });
    }
};
