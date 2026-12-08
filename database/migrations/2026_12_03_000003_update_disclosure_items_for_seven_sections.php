<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('disclosure_items', function (Blueprint $table) {
            $table->string('sr_label', 20)->nullable()->after('sr_no');
            $table->string('col3')->nullable()->after('extra');
            $table->string('col4')->nullable()->after('col3');
        });
    }

    public function down(): void
    {
        Schema::table('disclosure_items', function (Blueprint $table) {
            $table->dropColumn(['sr_label', 'col3', 'col4']);
        });
    }
};
