<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Good extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $dates = ['deleted_at'];
    protected $guarded = ['id'];

    public function images()
    {
        return $this->hasMany(GoodImage::class, 'good_id', 'id');
    }

    public function numberViews()
    {
        return $this->morphOne(NumberView::class, 'item');
    }

    public function favorites()
    {
        return $this->morphMany(Favorite::class, 'item');
    }

    public function thisCategories()
    {
        return $this->hasMany(GoodCategory::class, 'good_id', 'id');
    }

    public function categories()
    {
        return $this->hasManyThrough(Category::class, GoodCategory::class,
            'good_id', 'id', 'id', 'category_id');
    }

    public function storeGoodCategories($categories)
    {
        foreach ($categories as $category) {
            GoodCategory::create([
                'category_id' => $category,
                'good_id' => $this->id
            ]);
        }
    }

    public function updateGoodCategories($categories)
    {
        if (!is_null($categories)) {
            GoodCategory::where('good_id', $this->id)->delete();
            foreach ($categories as $category) {
                GoodCategory::create([
                    'category_id' => $category,
                    'good_id' => $this->id
                ]);
            }
        }
    }

    public function storeGoodImages()
    {
        $images = GoodImage::where('good_id', null)->get();
        foreach ($images as $image) {
            $image->update([
                'alt' => $this->title,
                'image' => str_replace(url('/'), '', $image['image']),
                'thumbnail' => str_replace(url('/'), '', $image['thumbnail']),
                'good_id' => $this->id
            ]);
        }
    }

    public function updateGoodAjaxImagesUrls()
    {
        $images = GoodImage::where('good_id', $this->id)->get();
        foreach ($images as $image) {
            $image->update([
                'image' => str_replace(url('/'), '', $image['image']),
                'thumbnail' => str_replace(url('/'), '', $image['thumbnail']),
            ]);
        }
    }
}
