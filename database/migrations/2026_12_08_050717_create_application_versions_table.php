<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('application_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('internal_application_id')->constrained()->cascadeOnDelete();
            $table->string('version', 40);
            $table->string('apk_path')->nullable();
            $table->string('apk_original_name')->nullable();
            $table->unsignedBigInteger('apk_size')->nullable();
            $table->string('download_url')->nullable();
            $table->text('changelog')->nullable();
            $table->boolean('is_current')->default(false)->index();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->unique(['internal_application_id', 'version']);
        });

        DB::table('internal_applications')
            ->where('distribution_channel', 'store')
            ->whereNotNull('version')
            ->orderBy('id')
            ->each(function (object $application): void {
                DB::table('application_versions')->insert([
                    'internal_application_id' => $application->id,
                    'version' => $application->version,
                    'apk_path' => $application->apk_path,
                    'apk_original_name' => $application->apk_original_name,
                    'apk_size' => $application->apk_size,
                    'download_url' => $application->download_url,
                    'changelog' => $application->release_notes,
                    'is_current' => true,
                    'published_at' => $application->updated_at ?? now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_versions');
    }
};
