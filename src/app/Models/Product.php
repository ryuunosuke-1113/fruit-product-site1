<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name','price','origin','description','image_path',
    ];

    // 画像URL（無ければnoimage）
    public function getImageUrlAttribute(): string
    {
        if ($this->image_path) {
            return asset('storage/' . ltrim($this->image_path, '/'));
        }
        return asset('images/noimage.png');
    }
}
