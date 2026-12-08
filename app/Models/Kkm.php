<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kkm extends Model
{
    protected $table = 'kkm';
    protected $primaryKey = 'id_kkm';
    public $timestamps = false;

    protected $fillable = [
        'id_kkm',
        'id_kategori',
        'nilai_kkm'
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriKuis::class, 'id_kategori');
    }
}
