<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Murid extends Model
{
    protected $table = 'murid';
    public $timestamps = false;
    protected $primaryKey = 'nisn';
    protected $fillable = [
        'nisn', 'nama_lengkap', 'user_id', 'password', 'sekolah', 'kelas'
    ];

    protected $hidden = ['password'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class, 'nisn', 'nisn');
    }

    public function hasilKuis()
    {
        return $this->hasMany(HasilKuis::class, 'nisn', 'nisn');
    }
}
