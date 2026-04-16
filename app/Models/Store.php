<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
   protected $fillable = [
    'nama_toko',
    'deskripsi_toko',
    'alamat_toko',
    'link_alamat_gps',
    'foto_toko',
   ];
   
}
