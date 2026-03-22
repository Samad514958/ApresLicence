<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use App\Models\Category;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    public function index()
    {
        $livres = Livre::all();
        return view('bibliotheque.livres.index', compact('livres'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('bibliotheque.livres.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required',
            'auteur' => 'required',
            'category_id' => 'required|exists:categories,id',
        ]);

        Livre::create($request->all());
        return redirect()->route('livres.index')->with('success','Livre ajouté');
    }

    public function edit(Livre $livre)
    {
        $categories = Category::all();
        return view('bibliotheque.livres.edit', compact('livre','categories'));
    }

    public function update(Request $request, Livre $livre)
    {
        $request->validate([
            'titre' => 'required',
            'auteur' => 'required',
            'category_id' => 'required|exists:categories,id',
        ]);

        $livre->update($request->all());
        return redirect()->route('livres.index')->with('success','Livre mis à jour');
    }

    public function destroy(Livre $livre)
    {
        $livre->delete();
        return redirect()->route('livres.index')->with('success','Livre supprimé');
    }
}