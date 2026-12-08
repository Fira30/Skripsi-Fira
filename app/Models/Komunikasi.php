<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komunikasi extends Model
{
    protected $table = 'komunikasi';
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
