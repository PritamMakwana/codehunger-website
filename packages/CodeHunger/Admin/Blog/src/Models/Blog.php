<?php

namespace CodeHunger\Admin\Blog\Models;

use CodeHunger\Admin\Blog\Models\BlogCategory;
use CodeHunger\Admin\Users\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

class Blog extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($blog) {
            $blog->slug = $blog->slug ?? Str::slug($blog->title);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categories()
    {
        return $this->belongsToMany(BlogCategory::class, 'blog_blog_category');
    }
    public function seo()
    {
        return $this->hasOne(BlogSeo::class);
    }

    public function relatedBlogs()
    {
        return $this->hasOne(BlogRelated::class);
    }

    public function promotion()
    {
        return $this->hasOne(BlogWisePromotion::class);
    }

    public function incrementUniqueViews()
    {
        $sessionKey = 'viewed_blog_' . $this->id;
        if (!Session::has($sessionKey)) {
            $cacheKey = 'blog_view_' . $this->id . '_' . request()->ip();
            if (!Cache::has($cacheKey)) {
                $this->increment('views');
                Cache::put($cacheKey, true, now()->addHours(24));
            }
            Session::put($sessionKey, true);
        }
    }
}
