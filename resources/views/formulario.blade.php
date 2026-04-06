@extends('layouts.app')

@section('contenido')

<div class="card">
    <h2>Formulario </h2>

    <form method="POST" action="/procesar">
        @csrf

        <label>Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre') }}">
        @error('nombre')
            <div class="error">💔 {{ $message }}</div>
        @enderror

        <label>Edad</label>
        <input type="number" name="edad" value="{{ old('edad') }}">
        @error('edad')
            <div class="error">💔 {{ $message }}</div>
        @enderror

        <label>Ocupación</label>
        <select name="ocupacion">
            <option value="">Selecciona una opción</option>
            <option value="estudiante">Estudiante</option>
            <option value="profesionista">Profesionista</option>
            <option value="otro">Otro</option>
        </select>
        @error('ocupacion')
            <div class="error">💔 {{ $message }}</div>
        @enderror

        <button type="submit">Enviar ✨</button>
    </form>
</div>

@endsection