<?php

namespace CodeHunger\Admin\Blog\Models;

use CodeHunger\Admin\Blog\Models\Blog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogComment  extends Model
{
    use HasFactory;
    protected $guarded = [];

    /**
     * Relationship with Blog.
     */
    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }
}
