<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGoodRequest;
use App\Http\Requests\UpdateGoodRequest;
use App\Models\Category;
use App\Models\Good;
use App\Models\GoodImage;
use App\Models\NumberView;
use App\Services\DataService;
use Illuminate\Support\Facades\Redirect;

class GoodController extends Controller
{

    public function index()
    {
        $goods = Good::with('images', 'categories')->paginate(9);
        return view('site.shop.shop', compact('goods'));
    }


    public function create()
    {
        $categories = Category::where('type', 2)->get();
        $images = GoodImage::where('good_id', null)->get();
        return view('admin.shop.create', compact('categories', 'images'));
    }


    public function store(StoreGoodRequest $request)
    {
        $good = Good::create($request->validated());
        $good->storeGoodCategories($request->categories);
        $good->storeGoodImages();
        $nv = new NumberView();
        $nv->item()->associate($good)->save();
        return Redirect::route('good.show', ['url' => $good->url])->with('status', 'Товар добавлен');
    }


    public function show($url, DataService $dataService)
    {
        $good = Good::where('url', $url)->with(['images', 'categories'])->first();
        $goods = Good::where('id', '!=', $good->id)->with(['images', 'categories'])->get();
        $related_goods = count($goods) < 3 ? $goods : $goods->random(3);
        $pop_posts = $dataService->getPopPost();
        return view('site.shop.good', compact('good', 'related_goods', 'pop_posts'));
    }


    public function edit(Good $good)
    {
        $good = Good::with(['images', 'categories'])->findOrFail($good->id);
        $categories = Category::where('type', 2)->get();
        return view('admin.shop.edit', compact('good', 'categories'));
    }


    public function update(UpdateGoodRequest $request, Good $good)
    {
        $good->update($request->validated());
        $good->updateGoodCategories($request->categories);
        return Redirect::route('good.show', ['url' => $good->url])->with('status', 'Товар обновлен');
    }

    public function destroy(Good $good)
    {
        $good->thisCategories()->delete();
        $good->numberViews()->delete();
        $good->images()->delete();
        $good->delete();
        return redirect()->action([MainController::class, 'shop'])->with('status', 'Товар удален');
    }
}
