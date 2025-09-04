<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class LembagaEkonomiPage extends Model
{
    protected $fillable = ['jenis','judul','visi','misi','deskripsi','image_path'];

    public function imageUrl(): ?string {
        return $this->image_path ? Storage::url($this->image_path) : null;
    }
}
