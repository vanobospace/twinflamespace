<?php

namespace App\Models;

use App\Models\Traits\HasCategories;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    use HasCategories;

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
        return $this->belongsTo(User::class, 'author_id', 'id');
    }

    public function thisCategories()
    {
        return $this->hasMany(PostCategory::class, 'post_id', 'id');
    }

    public function categories()
    {
        return $this->hasManyThrough(
            Category::class,
            PostCategory::class,
            'post_id',
            'id',
            'id',
            'category_id'
        );
    }

    // HasCategories trait implementation
    protected function getCategoryPivotModel(): string
    {
        return PostCategory::class;
    }

    protected function getCategoryForeignKey(): string
    {
        return 'post_id';
    }
}

