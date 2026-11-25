<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration{public function up():void{Schema::table('internal_applications',fn(Blueprint $table)=>$table->string('card_background_path')->nullable()->after('logo_path'));}public function down():void{Schema::table('internal_applications',fn(Blueprint $table)=>$table->dropColumn('card_background_path'));}};
