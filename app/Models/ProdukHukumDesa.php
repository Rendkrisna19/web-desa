<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukHukumDesa extends Model
{
    protected $fillable = ['judul','tahun','kategori','tanggal_upload','file_path','created_by'];
    protected $casts   = ['tanggal_upload' => 'datetime'];
}
