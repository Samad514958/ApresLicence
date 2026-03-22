@extends('layouts.app')

@section('content')
<h1>Modifier l'Emprunt</h1>

<form action="{{ route('emprunts.update', $emprunt->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Étudiant:</label>
    <select name="student_id" required>
        @foreach($students as $student)
            <option value="{{ $student->id }}" {{ $emprunt->student_id == $student->id ? 'selected' : '' }}>{{ $student->nom }} {{ $student->prenom }}</option>
        @endforeach
    </select><br>

    <label>Livre:</label>
    <select name="livre_id" required>
        @foreach($livres as $livre)
            <option value="{{ $livre->id }}" {{ $emprunt->livre_id == $livre->id ? 'selected' : '' }}>{{ $livre->titre }}</option>
        @endforeach
    </select><br>

    <label>Date Emprunt:</label>
    <input type="date" name="date_emprunt" value="{{ $emprunt->date_emprunt }}" required><br>

    <label>Date Retour:</label>
    <input type="date" name="date_retour" value="{{ $emprunt->date_retour }}" required><br>

    <button type="submit">Mettre à jour</button>
</form>
@endsection