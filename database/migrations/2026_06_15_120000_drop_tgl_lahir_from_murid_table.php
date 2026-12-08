<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('murid', 'tgl_lahir')) {
            Schema::table('murid', function (Blueprint $table) {
                $table->dropColumn('tgl_lahir');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('murid', function (Blueprint $table) {
            $table->date('tgl_lahir')->nullable()->after('nama_lengkap');
        });
    }
};
