@extends('layouts.app')

@section('content')
<h1>Ajouter un Emprunt Suivi</h1>

<form action="{{ route('emprunters.store') }}" method="POST">
    @csrf
    <label>Étudiant:</label>
    <select name="student_id" required>
        @foreach($students as $student)
            <option value="{{ $student->id }}">{{ $student->nom }} {{ $student->prenom }}</option>
        @endforeach
    </select><br>

    <label>Livre:</label>
    <select name="livre_id" required>
        @foreach($livres as $livre)
            <option value="{{ $livre->id }}">{{ $livre->titre }}</option>
        @endforeach
    </select><br>

    <label>Status:</label>
    <select name="status" required>
        <option value="emprunté">Emprunté</option>
        <option value="retourné">Retourné</option>
    </select><br>

    <button type="submit">Enregistrer</button>
</form>
@endsection