<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Bpd extends Model
{
    protected $fillable = [
        'title', 'slug', 'image_path', 'description', 'sort_order', 'is_active'
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    // Auto generate slug saat create/update jika kosong
    protected static function booted(): void
    {
        static::creating(function (Bpd $m) {
            if (blank($m->slug)) {
                $m->slug = static::makeUniqueSlug($m->title);
            }
        });

        static::updating(function (Bpd $m) {
            if (blank($m->slug)) {
                $m->slug = static::makeUniqueSlug($m->title);
            }
        });
    }

    protected static function makeUniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;

        // pastikan unik
        while (static::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }
        return $slug;
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? Storage::url($this->image_path) : null;
    }
}
