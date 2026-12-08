<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilKuis extends Model
{
    protected $table = 'hasil_kuis';
    protected $primaryKey = 'id_hasil';
    public $timestamps = false;

    protected $fillable = [
        'id_hasil',
        'nisn',
        'id_kategori',
        'skor',
        'tanggal',
        'waktu'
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
