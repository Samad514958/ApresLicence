@extends('layouts.app')

@section('content')
<h1>Modifier l'Étudiant</h1>

<form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Nom:</label>
    <input type="text" name="nom" value="{{ $student->nom }}" required><br>

    <label>Prénom:</label>
    <input type="text" name="prenom" value="{{ $student->prenom }}" required><br>

    <label>Email:</label>
    <input type="email" name="email" value="{{ $student->email }}" required><br>

    <button type="submit">Mettre à jour</button>
</form>
@endsection