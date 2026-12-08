<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tbmenu extends Model
{
    protected $table = 'tbmenu';

    // Primary key tabel ini id_menu, bukan id.
    protected $primaryKey = 'id_menu';

    // Tabel ini tidak punya kolom created_at / updated_at.
    public $timestamps = false;

    protected $fillable = ['menu', 'urutan', 'link', 'id_induk', 'target'];

    protected $casts = [
        'urutan' => 'integer',
        'id_induk' => 'integer',
    ];

    // Menu induk (parent). id_induk = 0 berarti menu tingkat atas.
    public function indukMenu()
    {
        return $this->belongsTo(Tbmenu::class, 'id_induk', 'id_menu');
    }

    // Sub-menu dari menu ini.
    public function anak()
    {
        return $this->hasMany(Tbmenu::class, 'id_induk', 'id_menu');
    }
}
