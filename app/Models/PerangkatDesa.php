<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PerangkatDesa extends Model
{
    // Uncomment ini kalau tabel kamu SINGULAR:
    // protected $table = 'perangkat_desa';

    protected $fillable = ['title','image_path','intro','penjelasan','is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function imageUrl(): ?string
    {
        return $this->image_path ? Storage::disk('public')->url($this->image_path) : null;
    }
}
