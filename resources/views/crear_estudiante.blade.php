@extends('layouts.app')

@section('contenido')

<h2>Registrar Estudiante</h2>

<form action="/estudiantes" method="POST">

    @csrf

    <label>Nombre</label>

    <br>

    <input
        type="text"
        name="nombre"
        placeholder="Ingrese el nombre"
        required>

    <br><br>

    <label>Apellido</label>

    <br>

    <input
        type="text"
        name="apellido"
        placeholder="Ingrese el apellido"
        required>

    <br><br>

    <label>Correo Electrónico</label>

    <br>

    <input
        type="email"
        name="correo"
        placeholder="Ingrese el correo"
        required>

    <br><br>

    <button type="submit">

        Guardar Estudiante

    </button>

    <a href="/estudiantes">

        <button type="button">

            Cancelar

        </button>

    </a>

</form>

@endsection