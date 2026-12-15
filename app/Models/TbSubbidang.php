<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TbSubbidang extends Model
{
    protected $table = 'tbsubbidang';

    // Primary key tabel ini id_menu, bukan id.
    protected $primaryKey = 'id_subbidang';

    // Tabel ini tidak punya kolom created_at / updated_at.
    public $timestamps = false;

    protected $fillable = ['subbidang', 'id_bidang'];

    // protected $casts = [
    //     'id_bidang' => 'integer',
    // ];

    // Menu induk (parent). id_induk = 0 berarti menu tingkat atas.
    public function indukBidang()
    {
        return $this->belongsTo(TbBidang::class, 'id_bidang', 'id_bidang');
    }

    // Sub-menu dari menu ini.
    public function anak()
    {
        return $this->hasMany(TbSubbidang::class, 'id_bidang', 'id_subbidang');
    }
}
