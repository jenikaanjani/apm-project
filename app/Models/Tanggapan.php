<?php

namespace App\Models;

use Illuminate\Database\Eloquent\factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    use MasFactory;
    protected $fillabel= ['users_id', 'pengaduan_id', 'tanggaltanggapan', 'tanggapan'];
    protected $table = 'tanggapan';
    //Nilai Balik relasi ke tabel pengaduan
    public function pengaduan()
    {
        return $this->belongsTo('pengaduan', 'pengaduan_id', 'id');
    }
    //Nilai Balik Relasi ke tabel user
    public function user()
    {
        return $this->belongsTo('users', 'users_id', 'id');
    }
}
