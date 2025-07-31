@extends('layouts.app')

@section('content')
<head>
<h2>Editar Autoevaluación</h2>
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
    
<form action="{{ route('autoevaluaciones.update', $autoevaluacion->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="usuario_id">Usuario:</label>
    <input type="number" name="usuario_id" value="{{ $autoevaluacion->usuario_id }}" required><br>

    <label for="fecha">Fecha:</label>
    <input type="date" name="fecha" value="{{ $autoevaluacion->fecha }}" required><br>

    <label for="nivel_ansiedad">Nivel de Ansiedad:</label>
    <input type="number" name="nivel_ansiedad" value="{{ $autoevaluacion->nivel_ansiedad }}" required><br>

    <label for="nivel_depresion">Nivel de Depresión:</label>
    <input type="number" name="nivel_depresion" value="{{ $autoevaluacion->nivel_depresion }}" required><br>

    <label for="comentario">Comentario:</label>
    <textarea name="comentario">{{ $autoevaluacion->comentario }}</textarea><br>

    <button type="submit">Actualizar</button>
</form>
    
</body>
@endsection
