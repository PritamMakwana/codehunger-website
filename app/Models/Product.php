<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'slug',
        'description',
        'thumbnail',
        'price',
        'demo_link'
    ];

    public function screenshots()
    {
        return $this->hasMany(Screenshot::class);
    }
}
