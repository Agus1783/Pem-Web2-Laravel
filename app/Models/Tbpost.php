<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tbpost extends Model
{
    protected $table = 'tbpost';

    // Primary key tabel ini id_post, bukan id.
    protected $primaryKey = 'id_post';

    // Tabel ini tidak punya kolom created_at / updated_at.
    public $timestamps = false;

    protected $fillable = [
        'judul_post',
        'isi_post',
        'tgl_post',
        'id_kategori',
        'status',
        'gambar',
    ];

    protected $casts = [
        'id_kategori' => 'integer',
        'status' => 'integer',
    ];
}
