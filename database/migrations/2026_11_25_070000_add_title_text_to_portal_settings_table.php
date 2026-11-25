<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration{public function up():void{Schema::table('portal_settings',fn(Blueprint $table)=>$table->string('title_text',160)->nullable()->default('PORTAL APLIKASI')->after('title_image_path'));}public function down():void{Schema::table('portal_settings',fn(Blueprint $table)=>$table->dropColumn('title_text'));}};
