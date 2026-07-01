@extends('layouts.app')

@section('contenido')

<h2>Listado de Estudiantes</h2>

<a href="/estudiantes/crear">

    ➕ Nuevo Estudiante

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

        @foreach($estudiantes as $estudiante)

        <tr>

            <td>{{ $estudiante->id }}</td>

            <td>{{ $estudiante->nombre }}</td>

            <td>{{ $estudiante->apellido }}</td>

            <td>{{ $estudiante->correo }}</td>

            <td>

                <a href="/estudiantes/{{ $estudiante->id }}/editar">

                    Editar

                </a>

                |

                <form action="/estudiantes/{{ $estudiante->id }}" method="POST" style="display:inline;">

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