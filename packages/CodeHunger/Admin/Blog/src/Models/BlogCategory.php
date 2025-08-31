<?php

namespace CodeHunger\Admin\Blog\Models;

use CodeHunger\Admin\Blog\Models\Blog;
use CodeHunger\Admin\Users\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogCategory  extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($category) {
            if (!$category->slug || $category->isDirty('name')) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship with Blogs (many-to-many).
     */
    public function blogs()
    {
        return $this->belongsToMany(Blog::class, 'blog_blog_category', 'blog_category_id', 'blog_id');
    }
}
