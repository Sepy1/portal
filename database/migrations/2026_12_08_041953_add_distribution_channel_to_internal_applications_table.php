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
            $table->string('distribution_channel', 20)->default('portal')->after('slug')->index();
            $table->string('url')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('internal_applications', function (Blueprint $table) {
            $table->dropIndex(['distribution_channel']);
            $table->dropColumn('distribution_channel');
            $table->string('url')->nullable(false)->change();
        });
    }
};
