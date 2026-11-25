<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration{public function up():void{Schema::table('portal_settings',fn(Blueprint $table)=>$table->string('banner_background_path')->nullable()->after('company_logo_path'));}public function down():void{Schema::table('portal_settings',fn(Blueprint $table)=>$table->dropColumn('banner_background_path'));}};
