<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('murid')->update([
            'sekolah' => 'SMPN 27 Banjarmasin',
        ]);
    }

    public function down(): void
    {
        // No-op: previous sekolah values are not recoverable.
    }
};
