<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('murid', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->after('nama_lengkap');
        });
    
        Schema::table('guru', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->after('nama_lengkap');
        });
    }
    
    public function down()
    {
        Schema::table('murid', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    
        Schema::table('guru', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }    
};
