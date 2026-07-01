@extends('layouts.app')

@section('contenido')

<h2>Registrar Materia</h2>

<form action="/materias" method="POST">

        @csrf

        <label>Nombre de la Materia</label>

        <br>

        <input
                type="text"
                name="nombre"
                placeholder="Ingrese el nombre de la materia"
                required
           >

        <br><br>

        <label>Créditos</label>

        <br>

        <input
                type="number"
                name="creditos"
                placeholder="Ingrese la cantidad de créditos"
                required
           >

        <br><br>

        <button type="submit">

                Guardar Materia

            </button>

        <a href="/materias">

                <button type="button">

                        Cancelar

                    </button>

            </a>

</form>

@endsection