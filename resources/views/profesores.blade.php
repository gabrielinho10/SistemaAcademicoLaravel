@extends('layouts.app')

@section('contenido')

<h2>Listado de Profesores</h2>

<a href="/profesores/crear">

    ➕ Nuevo Profesor

</a>

<br><br>

<table border="1" cellpadding="8">

    <thead>

        <tr>

            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Correo</th>
            <th>Acciones</th>

        </tr>

    </thead>

    <tbody>

        @foreach($profesores as $profesor)

        <tr>

            <td>{{ $profesor->id }}</td>

            <td>{{ $profesor->nombre }}</td>

            <td>{{ $profesor->apellido }}</td>

            <td>{{ $profesor->correo }}</td>

            <td>

                <a href="/profesores/{{ $profesor->id }}/editar">

                    Editar

                </a>

                |

                <form action="/profesores/{{ $profesor->id }}" method="POST" style="display:inline;">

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