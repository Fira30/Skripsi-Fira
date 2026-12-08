<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedback';
    protected $primaryKey = 'id_feedback';
    public $timestamps = false;

    protected $fillable = [
        'id_feedback',
        'nisn',
        'id_kategori',
        'pertanyaan',
        'jawaban',
        'datetime',
        'feedback_guru',
        'feedback_baca',
        'tipe_aktivitas',
        'nilai',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriKuis::class, 'id_kategori');
    }

    public function siswa()
    {
        return $this->belongsTo(Murid::class, 'nisn', 'nisn');
    }

}
