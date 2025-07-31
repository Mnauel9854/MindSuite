@extends('layouts.app')

@section('content')
    <h2>Detalle de Autoevaluación</h2>
    <p><strong>Usuario:</strong> {{ $autoevaluacion->usuario->name }}</p>
    <p><strong>Fecha:</strong> {{ $autoevaluacion->fecha }}</p>
    <p><strong>Ansiedad:</strong> {{ $autoevaluacion->nivel_ansiedad }}</p>
    <p><strong>Depresión:</strong> {{ $autoevaluacion->nivel_depresion }}</p>
    <p><strong>Comentario:</strong> {{ $autoevaluacion->comentario }}</p>
@endsection
