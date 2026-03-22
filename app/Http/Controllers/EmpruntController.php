<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\Livre;
use App\Models\Student;
use Illuminate\Http\Request;

class EmpruntController extends Controller
{
    public function index()
    {
        $emprunts = Emprunt::all();
        return view('bibliotheque.emprunts.index', compact('emprunts'));
    }

    public function create()
    {
        $students = Student::all();
        $livres = Livre::all();
        return view('bibliotheque.emprunts.create', compact('students','livres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'=>'required|exists:students,id',
            'livre_id'=>'required|exists:livres,id',
            'date_emprunt'=>'required|date',
            'date_retour'=>'required|date',
        ]);

        Emprunt::create($request->all());
        return redirect()->route('emprunts.index')->with('success','Emprunt ajouté');
    }

    public function edit(Emprunt $emprunt)
    {
        $students = Student::all();
        $livres = Livre::all();
        return view('bibliotheque.emprunts.edit', compact('emprunt','students','livres'));
    }

    public function update(Request $request, Emprunt $emprunt)
    {
        $request->validate([
            'student_id'=>'required|exists:students,id',
            'livre_id'=>'required|exists:livres,id',
            'date_emprunt'=>'required|date',
            'date_retour'=>'required|date',
        ]);

        $emprunt->update($request->all());
        return redirect()->route('emprunts.index')->with('success','Emprunt mis à jour');
    }

    public function destroy(Emprunt $emprunt)
    {
        $emprunt->delete();
        return redirect()->route('emprunts.index')->with('success','Emprunt supprimé');
    }
}
