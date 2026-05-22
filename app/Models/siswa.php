<?php

namespace App\Models;
use App\Models\kelas;
use Illuminate\Database\Eloquent\Model;

class siswa extends Model
{
    protected $guarded = ['id'];
    public function kelas(){
        return $this->belongsTo(kelas::class,'kelas_id','id');
    }
}
