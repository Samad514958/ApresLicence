<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('bibliotheque.students.index', compact('students'));
    }

    public function create()
    {
        return view('bibliotheque.students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'=>'required',
            'prenom'=>'required',
            'email'=>'required|email'
        ]);

        Student::create($request->all());
        return redirect()->route('students.index')->with('success','Étudiant ajouté');
    }

    public function edit(Student $student)
    {
        return view('bibliotheque.students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nom'=>'required',
            'prenom'=>'required',
            'email'=>'required|email'
        ]);

        $student->update($request->all());
        return redirect()->route('students.index')->with('success','Étudiant mis à jour');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success','Étudiant supprimé');
    }
}