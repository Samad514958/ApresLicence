<?php

namespace App\Http\Controllers;

use App\Models\Emprunter;
use App\Models\Student;
use App\Models\Livre;
use Illuminate\Http\Request;

class EmprunterController extends Controller
{
    public function index()
    {
        $emprunters = Emprunter::all();
        return view('bibliotheque.emprunters.index', compact('emprunters'));
    }

    public function create()
    {
        $students = Student::all();
        $livres = Livre::all();
        return view('bibliotheque.emprunters.create', compact('students','livres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'=>'required|exists:students,id',
            'livre_id'=>'required|exists:livres,id',
            'status'=>'required'
        ]);

        Emprunter::create($request->all());
        return redirect()->route('emprunters.index')->with('success','Emprunt ajouté');
    }

    public function edit(Emprunter $emprunter)
    {
        $students = Student::all();
        $livres = Livre::all();
        return view('bibliotheque.emprunters.edit', compact('emprunter','students','livres'));
    }

    public function update(Request $request, Emprunter $emprunter)
    {
        $request->validate([
            'student_id'=>'required|exists:students,id',
            'livre_id'=>'required|exists:livres,id',
            'status'=>'required'
        ]);

        $emprunter->update($request->all());
        return redirect()->route('emprunters.index')->with('success','Emprunt mis à jour');
    }

    public function destroy(Emprunter $emprunter)
    {
        $emprunter->delete();
        return redirect()->route('emprunters.index')->with('success','Emprunt supprimé');
    }
}