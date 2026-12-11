<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $table = 'hotels';

    protected $fillable = [
        'nama',
        'slug',
        'bintang',
        'harga',
        'harga_label',
        'area',
        'alamat',
        'kontak',
        'kamar',
        'gambar',
        'deskripsi',
        'fasilitas',
        'destinasi_terdekat',
        'is_published',
    ];

    protected $casts = [
        'bintang'      => 'integer',
        'harga'        => 'integer',
        'kamar'        => 'integer',
        'fasilitas'    => 'array',
        'is_published' => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
