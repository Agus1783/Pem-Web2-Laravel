<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TbBidang extends Model
{
    protected $table = 'tbbidang';

    protected $primaryKey = 'id_bidang';

    public $timestamps = false;

    protected $fillable = ['bidang'];

    public function subbidangs()
    {
        return $this->hasMany(TbSubbidang::class, 'id_bidang', 'id_bidang');
    }
}
