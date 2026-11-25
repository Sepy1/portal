<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('internal_applications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('url');
            $table->string('category')->index();
            $table->string('icon', 12)->default('grid');
            $table->string('color', 7)->default('#2563EB');
            $table->string('status')->default('Aktif');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_embeddable')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internal_applications');
    }
};
