<?php

namespace App\Http\Controllers;

use App\Models\Good;
use App\Models\Post;

class DashboardController extends Controller
{
    public function index()
    {
        $posts = Post::with('numberViews')->get()->sortByDesc('numberViews.show_count_ip');
        $goods = Good::with('numberViews')->get()->sortByDesc('numberViews.show_count_ip');
        return view('admin.dashboard.index', compact('posts', 'goods'));
    }
    public function orders()
    {

        return view('admin.dashboard.orders');
    }
}
