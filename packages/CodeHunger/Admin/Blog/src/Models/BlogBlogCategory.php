<?php

namespace CodeHunger\Admin\Blog\Models;

use CodeHunger\Admin\Blog\Models\Blog;
use CodeHunger\Admin\Blog\Models\BlogCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogBlogCategory extends Model
{
    use HasFactory;

    protected $table = 'blog_blog_category';
    public $timestamps = false;
    protected $guarded = [];

    /**
     * Relationship with Blog.
     */
    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }

    /**
     * Relationship with BlogCategory.
     */
    public function blogCategory()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }
}
