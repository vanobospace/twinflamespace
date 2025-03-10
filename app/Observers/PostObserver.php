<?php

namespace App\Observers;

use App\Models\Post;
use App\Services\DataService;
use Illuminate\Support\Facades\Cache;

class PostObserver
{
    protected $dataService;

    public function __construct(DataService $dataService)
    {
        $this->dataService = $dataService;
    }

    /**
     * Handle the Post "created" event.
     *
     * @param \App\Models\Post $post
     * @return void
     */
    public function created(Post $post)
    {
//        $main_posts = Post::with('user')->orderBy('created_at', 'DESC')->limit(6)->get();
//        $main_posts = $this->dataService->setDateCreatedObjects($main_posts);
//        $pop_posts = $this->dataService->getPopPost();
//        $blog_posts = Post::with('user')->orderBy('created_at', 'DESC')->paginate(10);
//        $blog_posts = $this->dataService->setDateCreatedObjects($blog_posts);
//        Cache::put('main.posts', $main_posts);
//        Cache::put('pop.posts', $pop_posts);
//        Cache::put('blog.posts', $blog_posts);
    }

    /**
     * Handle the Post "updated" event.
     *
     * @param \App\Models\Post $post
     * @return void
     */
    public function updated(Post $post)
    {
//        $main_posts = Post::with('user')->orderBy('created_at', 'DESC')->limit(6)->get();
//        $main_posts = $this->dataService->setDateCreatedObjects($main_posts);
//        $pop_posts = $this->dataService->getPopPost();
//        $blog_posts = Post::with('user')->orderBy('created_at', 'DESC')->paginate(10);
//        $blog_posts = $this->dataService->setDateCreatedObjects($blog_posts);
//        Cache::put('main.posts', $main_posts);
//        Cache::put('pop.posts', $pop_posts);
//        Cache::put('blog.posts', $blog_posts);
    }

    /**
     * Handle the Post "deleted" event.
     *
     * @param \App\Models\Post $post
     * @return void
     */
    public function deleted(Post $post)
    {
//        $main_posts = Post::with('user')->orderBy('created_at', 'DESC')->limit(6)->get();
//        $main_posts = $this->dataService->setDateCreatedObjects($main_posts);
//        $pop_posts = $this->dataService->getPopPost();
//        $blog_posts = Post::with('user')->orderBy('created_at', 'DESC')->paginate(10);
//        $blog_posts = $this->dataService->setDateCreatedObjects($blog_posts);
//        Cache::put('main.posts', $main_posts);
//        Cache::put('pop.posts', $pop_posts);
//        Cache::put('blog.posts', $blog_posts);
    }

    /**
     * Handle the Post "restored" event.
     *
     * @param \App\Models\Post $post
     * @return void
     */
    public function restored(Post $post)
    {
        //
    }

    /**
     * Handle the Post "force deleted" event.
     *
     * @param \App\Models\Post $post
     * @return void
     */
    public function forceDeleted(Post $post)
    {
        //
    }
}
