<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    use MasFactory;
    protected $fillable= ['users_id,', 'pengaduan_id', 'tanggaltanggapan', 'tanggapan'];
    protected $table = 'tanggapan';
    // Nilai balik relasi ke tabel pengaduan
    public function pengaduan()
    {
        return $this->belongsTo('pengaduan', 'pengaduan_id', 'id');
    }
    // Nilai balik relasi ke tabel user
    public function users()
    {
        return $this->belongsTo('users', 'users_id', 'id');
    }
}
