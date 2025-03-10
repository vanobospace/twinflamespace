<?php

namespace App\Http\Controllers;

use App\Models\Good;
use App\Models\GoodImage;
use Illuminate\Http\Request;

class AjaxController extends Controller
{
    public function imageLoad(Request $request)
    {
        GoodImage::where('good_id', null)->delete();//на случай замены фото
        foreach ($request->url as $image) {
            GoodImage::create([
                'alt' => $image['name'],
                'image' => $image['url'],
                'thumbnail' => $image['thumb_url']
            ]);
        }
        return response()->json('success', 200);
    }

    public function imageReload(Request $request, $id)
    {
        GoodImage::where('good_id', $id)->delete();//на случай замены фото
        $good = Good::findOrFail($id);
        foreach ($request->url as $image) {
            GoodImage::create([
                'alt' => $good->title,
                'image' => $image['url'],
                'thumbnail' => $image['thumb_url'],
                'good_id' => $id
            ]);
        }
        $good->updateGoodAjaxImagesUrls();
        return response()->json(['success' => $id], 200);
    }
}
