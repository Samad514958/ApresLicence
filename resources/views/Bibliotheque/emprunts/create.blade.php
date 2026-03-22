@extends('layouts.app')

@section('content')
<h1>Ajouter un Emprunt</h1>

<form action="{{ route('emprunts.store') }}" method="POST">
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

    <label>Date Emprunt:</label>
    <input type="date" name="date_emprunt" required><br>

    <label>Date Retour:</label>
    <input type="date" name="date_retour" required><br>

    <button type="submit">Enregistrer</button>
</form>
@endsection