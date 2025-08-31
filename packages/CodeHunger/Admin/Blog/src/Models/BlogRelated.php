<?php

namespace CodeHunger\Admin\Blog\Models;

use CodeHunger\Admin\Blog\Models\Blog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogRelated extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $casts = [
        'related' => 'array',
    ];

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }
}
