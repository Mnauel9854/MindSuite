@extends('layouts.app')

@section('content')
<head>
<h2>Registrar Nueva Autoevaluación</h2>
</head>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            color: #2c3e50;
            margin: 0;
            padding: 0 20px;
        }

        header {
            background-color: #4a90e2;
            padding: 20px 0;
            color: white;
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 2px;
        }

        main {
            max-width: 900px;
            margin: 30px auto;
            background: white;
            padding: 30px 40px;
            box-shadow: 0 4px 12px rgb(0 0 0 / 0.1);
            border-radius: 8px;
        }

        h1, h2 {
            color: #34495e;
        }

        p {
            line-height: 1.6;
            font-size: 1.1rem;
        }

        button, input[type="submit"] {
            background-color: #4a90e2;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 20px;
            font-weight: 700;
        }

        button:hover, input[type="submit"]:hover {
            background-color: #357ABD;
        }

        nav {
            margin-top: 15px;
            text-align: center;
        }

        nav a {
            color: #4a90e2;
            margin: 0 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: color 0.3s ease;
        }

        nav a:hover {
            color: #357ABD;
        }

        footer {
            margin-top: 50px;
            text-align: center;
            font-size: 0.9rem;
            color: #999;
            padding-bottom: 20px;
        }

        form {
            margin-top: 25px;
        }

        input[type="text"],
        input[type="email"],
        textarea,
        select {
            width: 100%;
            padding: 10px 12px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
            resize: vertical;
            box-sizing: border-box;
        }

        label {
            font-weight: 600;
            margin-top: 15px;
            display: block;
            color: #34495e;
        }
    </style>
<body>
    

<form action="{{ route('autoevaluaciones.store') }}" method="POST">
    @csrf

    <div>
        <label for="usuario_id">Usuario:</label>
        <select name="usuario_id" required>
            @foreach(App\Models\User::all() as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="fecha">Fecha:</label>
        <input type="date" name="fecha" value="{{ date('Y-m-d') }}" required>
    </div>

    <div>
        <label for="nivel_ansiedad">Nivel de Ansiedad (1-5):</label>
        <input type="number" name="nivel_ansiedad" min="1" max="5" required>
    </div>

    <div>
        <label for="nivel_depresion">Nivel de Depresión (1-5):</label>
        <input type="number" name="nivel_depresion" min="1" max="5" required>
    </div>

    <div>
        <label for="comentario">Comentario:</label>
        <textarea name="comentario"></textarea>
    </div>

    <button type="submit">Guardar</button>
    <a href="{{ route('autoevaluaciones.index') }}">Cancelar</a>
</form>

</body>
@endsection
