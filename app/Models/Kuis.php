<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kuis extends Model
{
    protected $table = 'kuis';
    protected $primaryKey = 'id_kuis';
    public $timestamps = false;

    protected $fillable = [
        'id_kuis',
        'id_kategori',
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'jawaban_benar'
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriKuis::class, 'id_kategori');
    }
}
