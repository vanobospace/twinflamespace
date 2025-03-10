<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function numberViews()
    {
        return $this->morphOne(NumberView::class, 'item');
    }

    public function favorite()
    {
        return $this->morphOne(Favorite::class, 'item');
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'author_id', 'id');
    }

    public function thisCategories()
    {
        return $this->hasMany(PostCategory::class, 'post_id', 'id');
    }

    public function categories()
    {
        return $this->hasManyThrough(Category::class, PostCategory::class,
            'post_id', 'id', 'id', 'category_id');
    }

    public function storePostCategories($categories)
    {
        foreach ($categories as $category) {
            PostCategory::create([
                'category_id' => $category,
                'post_id' => $this->id
            ]);
        }
    }

    public function updatePostCategories($categories)
    {
        if (!is_null($categories)) {
            PostCategory::where('post_id', $this->id)->delete();
            foreach ($categories as $category) {
                PostCategory::create([
                    'category_id' => $category,
                    'post_id' => $this->id
                ]);
            }
        }
    }
}
