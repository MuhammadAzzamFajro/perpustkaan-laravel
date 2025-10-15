<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jenis extends Model
{
    use SoftDeletes;

    protected $table = 'jenis';

    protected $fillable = [
        'nama',
        'slug'
    ];

    public function buku()
    {
        return $this->hasMany(Buku::class, 'jenis_id');
    }
}
