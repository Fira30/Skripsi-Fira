<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('komunikasi')) {
            Schema::create('komunikasi', function (Blueprint $table) {
                $table->bigIncrements('id_feedback');
                $table->string('nisn');
                $table->unsignedBigInteger('id_kategori');
                $table->text('pertanyaan');
                $table->text('jawaban')->nullable();
                $table->dateTime('datetime')->nullable();
                $table->text('feedback_guru')->nullable();
                $table->tinyInteger('feedback_baca')->default(0);
                $table->integer('nilai')->nullable();
            });
        }

        if (Schema::hasTable('feedback') && Schema::hasColumn('feedback', 'tipe_aktivitas')) {
            $rows = DB::table('feedback')
                ->where('tipe_aktivitas', 'mengkomunikasikan')
                ->select([
                    'id_feedback',
                    'nisn',
                    'id_kategori',
                    'pertanyaan',
                    'jawaban',
                    'datetime',
                    'feedback_guru',
                    'feedback_baca',
                    'nilai',
                ])
                ->get();

            foreach ($rows as $row) {
                DB::table('komunikasi')->updateOrInsert(
                    ['id_feedback' => $row->id_feedback],
                    [
                        'nisn' => $row->nisn,
                        'id_kategori' => $row->id_kategori,
                        'pertanyaan' => $row->pertanyaan,
                        'jawaban' => $row->jawaban,
                        'datetime' => $row->datetime,
                        'feedback_guru' => $row->feedback_guru,
                        'feedback_baca' => $row->feedback_baca ?? 0,
                        'nilai' => $row->nilai,
                    ]
                );
            }

            DB::table('feedback')
                ->where('tipe_aktivitas', 'mengkomunikasikan')
                ->delete();
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('komunikasi')) {
            Schema::dropIfExists('komunikasi');
        }
    }
};
