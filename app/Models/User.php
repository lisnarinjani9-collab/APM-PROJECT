<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Import model relasi
use App\Models\Pengaduan;
use App\Models\Tanggapan;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'nik',
        'jeniskelamin',
        'alamat',
        'role',
        'notelepon',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        
            'email_verified_at' => 'datetime',
        ];

    // Relasi ke tabel pengaduan
    public function pengaduan()
    {
        return $this->hasMany('Pengaduan', 'masyarakat_id', 'id');
    }

    // Relasi ke tabel tanggapan
    public function tanggapan()
    {
        return $this->hasMany('Tanggapan', 'user_id', 'id');
    }
    // Nilai balik relasi ke tabel user
    public function users()
    {
        return $this->belongsTo('users', 'users_id', 'id');
    }
}