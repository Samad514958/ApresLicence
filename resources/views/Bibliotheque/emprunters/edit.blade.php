@extends('layouts.app')

@section('content')
<h1>Modifier l'Emprunt Suivi</h1>

<form action="{{ route('emprunters.update', $emprunter->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Étudiant:</label>
    <select name="student_id" required>
        @foreach($students as $student)
            <option value="{{ $student->id }}" {{ $emprunter->student_id == $student->id ? 'selected' : '' }}>{{ $student->nom }} {{ $student->prenom }}</option>
        @endforeach
    </select><br>

    <label>Livre:</label>
    <select name="livre_id" required>
        @foreach($livres as $livre)
            <option value="{{ $livre->id }}" {{ $emprunter->livre_id == $livre->id ? 'selected' : '' }}>{{ $livre->titre }}</option>
        @endforeach
    </select><br>

    <label>Status:</label>
    <select name="status" required>
        <option value="emprunté" {{ $emprunter->status=='emprunté'?'selected':'' }}>Emprunté</option>
        <option value="retourné" {{ $emprunter->status=='retourné'?'selected':'' }}>Retourné</option>
    </select><br>

    <button type="submit">Mettre à jour</button>
</form>
@endsection