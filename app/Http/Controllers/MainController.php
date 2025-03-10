<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Good;
use App\Models\Post;
use App\Models\User;
use App\Services\DataService;
use Illuminate\Http\Request;


class MainController extends Controller
{
    public function main(DataService $dataService)
    {
//        Cache::flush();
//        $main_posts = Cache::rememberForever('main.posts', function () use ($dataService) {
        $main_posts = Post::with(['user', 'numberViews'])->orderBy('created_at', 'DESC')->limit(6)->get();
        $main_posts = $dataService->setDateCreatedObjects($main_posts);
//            return $main_posts;
//        });
//        $pop_posts = Cache::rememberForever('pop.posts', function () use ($dataService) {
        $pop_posts = $dataService->getPopPost();
//            return $pop_posts;
//        });
        $goods = Good::with(['images', 'categories'])->get();
        $related_goods = count($goods) < 3 ? $goods : $goods->random(6);
        return view('site.main', ['main_posts' => $main_posts, 'pop_posts' => $pop_posts, 'related_goods' => $related_goods]);
    }

    public function post(Request $request, DataService $dataService, $url = null)
    {
        if (is_null($url)) {
//            $blog_posts = Cache::remember(($request->page ? 'blog.posts.' . $request->page : 'blog.posts'),
//                now()->addHours(24), function () use ($dataService) {
            $blog_posts = Post::with(['user', 'numberViews'])->orderBy('created_at', 'DESC')->paginate(10);
            $blog_posts = $dataService->setDateCreatedObjects($blog_posts);
//                    return $blog_posts;
//                });
            return view('site.blog.posts', ['blog_posts' => $blog_posts]);
        } else {

            $post = Post::with(['user', 'numberViews'])->where('url', $url)->first();
            $post = $dataService->setDateCreateObject($post);
            $next_post = Post::with(['user', 'numberViews'])->where('id', '>', $post->id)->orderBy('id', 'asc')->first() ?? Post::all()->first();
            $prev_post = Post::with(['user', 'numberViews'])->where('id', '<', $post->id)->orderBy('id', 'desc')->first() ?? Post::all()->last();
            return view('site.blog.post', [
                'post' => $post,
                'categories' => $post->categories,
                'next_post' => $next_post,
                'prev_post' => $prev_post,
            ]);
        }

    }

    public function postCategory(DataService $dataService, $url = null)
    {
        $category = Category::where('url', $url)->where('type', 1)->first();
        $posts = Post::with(['user', 'categories'])->whereHas('categories', function ($query) use ($category) {
            return $query->where('categories.id', $category->id);
        })->paginate(6);
        $posts = $dataService->setDateCreatedObjects($posts);
        return view('site.blog.category', [
            'category' => $category,
            'posts' => $posts
        ]);
    }

    public function shopCategory($url = null)
    {
        $category = Category::where('url', $url)->where('type', 2)->first();
        $goods = Good::with(['categories'])->whereHas('categories', function ($query) use ($category) {
            return $query->where('categories.id', $category->id);
        })->paginate(6);
        return view('site.shop.category', compact('goods', 'category'));

    }

    public function search(Request $request, DataService $dataService)
    {
        $posts = new Post;
        if ($request->has('keywords')) {
            $search = $request->keywords;
            $posts = Post::where('title', 'LIKE', "%$search%")
                ->orWhere('description', 'LIKE', "%$search%")
                ->paginate(8);

            $posts = $dataService->setDateCreatedObjects($posts);
        }

        return view('site.blog.posts', ['blog_posts' => $posts, 'search' => $search]);
    }

    public function about()
    {
        return view('site.about');
    }

    public function cleaning()
    {
        return view('site.projects.cleaning');
    }

    public function running()
    {
        return view('site.projects.running');
    }


}
