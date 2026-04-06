@extends('layouts.app')

@section('contenido')

<div class="card">
    <h2>Resultado 🌸</h2>

    <p><strong>Nombre:</strong> {{ $nombre }}</p>
    <p><strong>Edad:</strong> {{ $edad }}</p>
    <p><strong>Ocupación:</strong> {{ $ocupacion }}</p>

    <div class="mensaje">
        {{ $mensaje }}
    </div>

    <a href="/">← Volver</a>
</div>

@endsection