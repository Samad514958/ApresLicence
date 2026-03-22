<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('bibliotheque.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('bibliotheque.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nom'=>'required']);
        Category::create($request->all());
        return redirect()->route('categories.index')->with('success','Catégorie ajoutée');
    }

    public function edit(Category $category)
    {
        return view('bibliotheque.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate(['nom'=>'required']);
        $category->update($request->all());
        return redirect()->route('categories.index')->with('success','Catégorie mise à jour');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success','Catégorie supprimée');
    }
}