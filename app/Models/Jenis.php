<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Buku;

class Jenis extends Model
{
    use HasFactory, Sluggable, SoftDeletes; // Pastikan 'Sluggable' ada di sini



    /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'nama' 
            ]
        ];


    }
    public function buku(): HasMany
    {
        return $this->hasMany(Buku::class);
    }
}
