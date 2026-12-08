<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('feedback') || !Schema::hasTable('komunikasi')) {
            return;
        }

        $pertanyaanKomunikasi = [
            'Sebutkan 3 contoh campuran yang ada di sekitar kita!',
            'Apa yang kalian ketahui tentang sifat campuran dan zat penyusunnya?',
            'Mengapa udara disebut sebagai campuran?',
            'Bagaimana cara kita bisa memisahkan garam dari air laut?',
            'Menurut kalian, mengapa penting mempelajari campuran dalam kehidupan sehari-hari?',
            'Kesimpulan tentang materi campuran di sekitar kita',
            'Apa perbedaan utama antara campuran homogen dan heterogen?',
            'Mengapa larutan gula termasuk campuran homogen, sedangkan air dan pasir termasuk suspensi?',
            'Sebutkan satu contoh koloid yang ada di sekitar kita dan jelaskan mengapa termasuk koloid.',
            'Bagaimana pengaruh jumlah zat terlarut terhadap konsentrasi sebuah larutan?',
            'Mengapa gula bisa larut sempurna dalam air?',
            'Kesimpulan tentang materi pembagian campuran',
            'Metode pemisahan campuran dengan cara menuangkan cairan jernih dari endapan disebut?',
            'Metode yang digunakan untuk memisahkan ampas kopi dari air kopi adalah?',
            'Pemisahan campuran yang memanfaatkan putaran cepat disebut?',
            'Metode pemisahan yang menggunakan magnet untuk menarik besi disebut?',
            'Metode pemisahan untuk membuat garam dari air laut adalah?',
            'Kesimpulan tentang materi metode pemisahan campuran',
        ];

        $rows = DB::table('feedback')
            ->whereIn('id_kategori', [1, 2, 3])
            ->whereIn('pertanyaan', $pertanyaanKomunikasi)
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
            ->whereIn('id_kategori', [1, 2, 3])
            ->whereIn('pertanyaan', $pertanyaanKomunikasi)
            ->delete();

        if (Schema::hasColumn('feedback', 'tipe_aktivitas')) {
            DB::table('feedback')
                ->whereNull('tipe_aktivitas')
                ->update(['tipe_aktivitas' => 'menanya']);
        }
    }

    public function down(): void
    {
        // No-op to avoid data collision on rollback.
    }
};
