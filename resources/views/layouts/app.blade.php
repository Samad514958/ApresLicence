<!DOCTYPE html>
<html>
<head>
    <title>Bibliothèque Laravel</title>
    <style>
        body { font-family: Arial, sans-serif; margin:20px; }
        nav a { margin-right: 15px; text-decoration: none; color: #007BFF; }
        nav a:hover { text-decoration: underline; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        table, th, td { border: 1px solid #ccc; }
        th, td { padding: 8px; text-align: left; }
        form { display: inline; }
        button { cursor: pointer; }
        h1 { margin-bottom: 15px; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('livres.index') }}">Livres</a>
        <a href="{{ route('categories.index') }}">Catégories</a>
        <a href="{{ route('students.index') }}">Étudiants</a>
        <a href="{{ route('emprunts.index') }}">Emprunts</a>
        <a href="{{ route('emprunters.index') }}">Emprunts Suivis</a>
    </nav>

    <hr>

    @yield('content')

</body>
</html>