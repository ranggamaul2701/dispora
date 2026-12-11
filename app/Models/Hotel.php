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
        'traveloka_url',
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

    public function travelokaLink(): string
    {
        return $this->traveloka_url ?: ('https://www.traveloka.com/id-id/search?q=' . urlencode($this->nama));
    }
}
