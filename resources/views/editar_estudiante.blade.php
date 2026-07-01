@extends('layouts.app')

@section('contenido')

<h2>Editar Estudiante</h2>

<form action="/estudiantes/{{ $estudiante->id }}" method="POST">

    @csrf

    @method('PUT')

    <label>Nombre</label>

    <br>

    <input
        type="text"
        name="nombre"
        value="{{ $estudiante->nombre }}"
        required>

    <br><br>

    <label>Apellido</label>

    <br>

    <input
        type="text"
        name="apellido"
        value="{{ $estudiante->apellido }}"
        required>

    <br><br>

    <label>Correo Electrónico</label>

    <br>

    <input
        type="email"
        name="correo"
        value="{{ $estudiante->correo }}"
        required>

    <br><br>

    <button type="submit">

        Actualizar Estudiante

    </button>

    <a href="/estudiantes">

        <button type="button">

            Cancelar

        </button>

    </a>

</form>

@endsection