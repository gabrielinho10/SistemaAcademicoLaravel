@extends('layouts.app')

@section('contenido')

<h2>Listado de Materias</h2>

<a href="/materias/crear">
    ➕ Nueva Materia
</a>

<br><br>

<table border="1" cellpadding="8">

    <thead>

        <tr>

            <th>ID</th>
            <th>Nombre</th>
            <th>Créditos</th>
            <th>Acciones</th>

        </tr>

    </thead>

    <tbody>

        @foreach($materias as $materia)

        <tr>

            <td>{{ $materia->id }}</td>
            <td>{{ $materia->nombre }}</td>
            <td>{{ $materia->creditos }}</td>

            <td>

                <a href="/materias/{{ $materia->id }}/editar">

                    Editar

                </a>

                |

                <form action="/materias/{{ $materia->id }}" method="POST" style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button type="submit">

                        Eliminar

                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endsection