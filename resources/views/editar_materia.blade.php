@extends('layouts.app')

@section('contenido')

<h2>Editar Materia</h2>

<form action="/materias/{{ $materia->id }}" method="POST">

    @csrf
    @method('PUT')

    <label>Nombre de la Materia</label>

    <br>

    <input
        type="text"
        name="nombre"
        value="{{ $materia->nombre }}"
        required>

    <br><br>

    <label>Créditos</label>

    <br>

    <input
        type="number"
        name="creditos"
        value="{{ $materia->creditos }}"
        required>

    <br><br>

    <button type="submit">

        Actualizar Materia

    </button>

    <a href="/materias">

        <button type="button">

            Cancelar

        </button>

    </a>

</form>

@endsection