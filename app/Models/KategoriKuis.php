<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriKuis extends Model
{
    protected $table = 'kategori_kuis';
    protected $primaryKey = 'id_kategori';
    public $timestamps = false;

    protected $fillable = [
        'id_kategori',
        'nama_kategori'
    ];

    public function kuis()
    {
        return $this->hasMany(Kuis::class, 'id_kategori');
    }

    public function hasilKuis()
    {
        return $this->hasMany(HasilKuis::class, 'id_kategori');
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class, 'id_kategori');
    }

    public function kkm()
    {
        return $this->hasOne(Kkm::class, 'id_kategori');
    }
}
