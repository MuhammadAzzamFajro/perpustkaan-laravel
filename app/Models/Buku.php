<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Buku extends Model
{
    use HasFactory, SoftDeletes;

    protected $table='buku';
    protected $primaryKey='id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    // Hapus 'id' dari sini. Biarkan database yang mengaturnya secara otomatis.
    protected $fillable = ['judul', 'jenis_id', 'kondisi', 'stok', 'gambar'];

    public function jenis()
    {
        return $this->belongsTo(Jenis::class);
    }
}
