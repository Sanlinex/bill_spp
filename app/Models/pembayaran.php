<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\siswa;
use App\Models\spp;
use App\Models\petugas;

class pembayaran extends Model
{
    protected $guarded = ['id'];
    public function siswa(){
        return $this->belongsTo(siswa::class,'siswa_id','id');
    }
    public function spp (){
        return $this->belongsTo(spp::class,'spp_id','id');
    }

    public function pengguna(){
        return $this->belongsTo(petugas::class);
    }
}
