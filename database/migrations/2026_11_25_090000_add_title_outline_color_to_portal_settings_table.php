<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration{public function up():void{Schema::table('portal_settings',fn(Blueprint $table)=>$table->string('title_outline_color',7)->default('#FFFFFF')->after('title_color'));}public function down():void{Schema::table('portal_settings',fn(Blueprint $table)=>$table->dropColumn('title_outline_color'));}};
