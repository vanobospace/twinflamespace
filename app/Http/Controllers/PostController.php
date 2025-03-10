<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\NumberView;
use App\Models\Post;
use App\Services\DataService;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {

    }


    public function create()
    {
        $categories = Category::where('type', 1)->get();
        return view('admin.posts.create', [
            'categories' => $categories
        ]);
    }


    public function store(Request $request, DataService $dataService)
    {
        $request->validate([
            'title' => 'required|unique:posts|max:255',
            'description' => 'required|max:255',
        ]);
        $request = $dataService->requestToDb($request);
        $post = Post::create($request->all());
        $post->storePostCategories($request->categories);
        $nv = new NumberView();
        $nv->item()->associate($post)->save();
        return redirect()->action([MainController::class, 'main'])->with('status', 'Пост создан');
    }


    public function show(DataService $dataService, $url = null)
    {
        $post = Post::with('categories')->where('url', $url)->first();
        $post = $dataService->setDateCreateObject($post);
        $next_post = Post::where('id', '>', $post->id)->orderBy('id', 'asc')->first() ?? Post::all()->first();
        $prev_post = Post::where('id', '<', $post->id)->orderBy('id', 'desc')->first() ?? Post::all()->last();
        return view('site.blog.post', [
            'post' => $post,
            'next_post' => $next_post,
            'prev_post' => $prev_post,
        ]);
    }


    public function edit(Post $post, DataService $dataService)
    {
        $post = $dataService->requestToFront($post);
        $categories = Category::where('type', 1)->get();
        return view('admin.posts.edit', [
            'post' => $post,
            'categories' => $categories,
        ]);
    }


    public function update(Request $request, Post $post, DataService $dataService)
    {
        $request->validate([
            'title' => 'required|max:255',
        ]);
        $request = $dataService->requestToDb($request, $post);
        $post->update($request->all());
        $post->updatePostCategories($request->categories);
        return redirect()->action([MainController::class, 'main'])->with('status', 'Пост обновлен');
    }


    public function destroy(Post $post)
    {
        $post->thisCategories()->delete();
        $post->numberViews()->delete();
        $post->delete();
        return redirect()->action([MainController::class, 'main'])->with('status', 'Пост удален');
    }
}
