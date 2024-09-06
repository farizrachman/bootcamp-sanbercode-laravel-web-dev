<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = DB::table('categories')->get();

        // dd($categories);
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
        DB::table('categories')->insert([
            'name' => $request->input('name')
        ]);

        //redirect ke halaman category
        return redirect('/category');
    }

    public function show($id)
    {
        // return $id;
        $categories = DB::table('categories')->find($id);

        // return $categories;
        return view('category.detail', ['categories' => $categories]);
    }

    public function edit($id)
    {
        $categories = DB::table('categories')->find($id);
        return view('category.edit', ['categories' => $categories]);
    }

    public function update($id, Request $request)
    {
        //validasi
        $request->validate([
            'name' => 'required',
        ]);
        
        // update
        $categories = DB::table('categories')
            ->where('id', $id)
            ->update(['name' => $request->input('name')]);

        //redirect ke halaman category
        return redirect('/category');
    }

    public function destroy($id)
    {
        // delete
        DB::table('categories')->where('id', $id)->delete();
        //redirect ke halaman category
        return redirect('/category');
    }
}
