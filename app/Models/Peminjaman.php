<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{

    protected $table = 'peminjaman';

    protected $fillable = [
        'nama_peminjam',
        'id_user',
        'id_buku',
        'tgl_pinjam',
        'tgl_kembali',
        'jumlah',
        'denda',
        'status',
        'approved'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function buku() {
        return $this->belongsTo(Buku::class, 'id_buku');
    }
}
