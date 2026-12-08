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
        Schema::table('internal_applications', function (Blueprint $table) {
            $table->string('apk_path')->nullable()->after('version');
            $table->string('apk_original_name')->nullable()->after('apk_path');
            $table->unsignedBigInteger('apk_size')->nullable()->after('apk_original_name');
            $table->text('release_notes')->nullable()->after('apk_size');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('internal_applications', function (Blueprint $table) {
            $table->dropColumn(['apk_path', 'apk_original_name', 'apk_size', 'release_notes']);
        });
    }
};
