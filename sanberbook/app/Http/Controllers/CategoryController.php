<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        
        $categories = Category::all();
        return view('category.index', ['categories' => $categories]);
    }

    public function create()
    {
        return view('category.create');
    }

    public function store(Request $request)
    {
        // dd($request)->all();

        // validasi
        $request->validate([
            'name' => 'required',
        ]);

        // insert data ke table categories
        $categories = new Category;

        $categories->name = $request->input('name');

        $categories->save();

        //redirect ke halaman category
        return redirect('/category');
    }

    public function show(string $id)
    {
        // detail
        $categories = Category::find($id);

        return view('category.detail', ['categories' => $categories]);
    }

    public function edit(string $id)
    {
        // edit
        $categories = Category::find($id);

        return view('category.edit', ['categories' => $categories]);
    }

    public function update(Request $request, string $id)
    {
        //validasi
        $request->validate([
            'name' => 'required',
        ]);
        
        // update
        $categories = Category::find($id);

        $categories->name = $request->input('name');

        $categories->save();

        return redirect('/category');
    }

    public function destroy(string $id)
    {
        // delete
        $categories = Category::find($id);

        $categories->delete();
        
        return redirect('/category');
    }
}
