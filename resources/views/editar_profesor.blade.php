@extends('layouts.app')

@section('contenido')

<h2>Editar Profesor</h2>

<form action="/profesores/{{ $profesor->id }}" method="POST">

    @csrf

    @method('PUT')

    <label>Nombre</label>

    <br>

    <input
        type="text"
        name="nombre"
        value="{{ $profesor->nombre }}"
        required>

    <br><br>

    <label>Apellido</label>

    <br>

    <input
        type="text"
        name="apellido"
        value="{{ $profesor->apellido }}"
        required>

    <br><br>

    <label>Correo Electrónico</label>

    <br>

    <input
        type="email"
        name="correo"
        value="{{ $profesor->correo }}"
        required>

    <br><br>

    <button type="submit">

        Actualizar Profesor

    </button>

    <a href="/profesores">

        <button type="button">

            Cancelar

        </button>

    </a>

</form>

@endsection