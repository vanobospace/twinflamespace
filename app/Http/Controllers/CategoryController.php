<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\DataService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', ['categories' => $categories]);
    }


    public function create()
    {
        return view('admin.categories.create');
    }


    public function store(Request $request, DataService $dataService)
    {
        $request->validate([
            'title' => 'required|unique:categories|max:255',
        ]);
        if (is_null($request['url']))
            $request['url'] = $dataService->setUrl($request['title']);
        Category::create($request->all());
        return redirect()->action([CategoryController::class, 'index'])->with('status', 'Категоря создана');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($url)
    {
        //
    }


    public function edit(Category $category)
    {
        return view('admin.categories.edit', ['category' => $category]);
    }


    public function update(Request $request, Category $category, DataService $dataService)
    {
        $request->validate([
            'title' => 'required|max:255',
        ]);
        if (is_null($category['url']))
            $request['url'] = $dataService->setUrl($request['title']);
        $category->update($request->all());
        return redirect()->action([CategoryController::class, 'index'])->with('status', 'Категория обновлена');
    }


    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->action([CategoryController::class, 'index'])->with('status', 'Категория удалена');
    }
}
