@extends('layouts.app')

@section('title', 'Detalle del Curso')

@section('content')
<div class="max-w-4xl">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Detalle del Curso</h1>
        <a href="{{ route('cursos.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Volver</a>
    </div>

    <div class="bg-white border border-gray-200 p-6 mb-6">
        <dl class="grid grid-cols-2 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500">Nombre</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $curso->nombre }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Precio</dt>
                <dd class="mt-1 text-sm text-gray-900">${{ number_format($curso->precio, 2) }}</dd>
            </div>
            <div class="col-span-2">
                <dt class="text-sm font-medium text-gray-500">Descripción</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $curso->descripcion }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Fecha de Inicio</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ date('d/m/Y', strtotime($curso->fecha_inicio)) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Fecha de Fin</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ date('d/m/Y', strtotime($curso->fecha_fin)) }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex space-x-4">
            <a href="{{ route('cursos.edit', $curso) }}" class="bg-gray-900 text-white px-4 py-2 text-sm font-medium hover:bg-gray-800">Editar</a>
            <form action="{{ route('cursos.destroy', $curso) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="border border-red-600 text-red-600 px-4 py-2 text-sm font-medium hover:bg-red-50" onclick="return confirm('¿Eliminar este curso?')">Eliminar</button>
            </form>
        </div>
    </div>

    <div class="bg-white border border-gray-200 p-6">
        <h2 class="text-lg font-medium text-gray-900 mb-4">Inscripciones ({{ $curso->inscripciones->count() }})</h2>
        @if($curso->inscripciones->count() > 0)
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Persona</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Monto</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($curso->inscripciones as $inscripcion)
                    <tr>
                        <td class="px-4 py-2 text-sm text-gray-900">{{ $inscripcion->persona->nombres }} {{ $inscripcion->persona->apellidos }}</td>
                        <td class="px-4 py-2 text-sm text-gray-500">{{ date('d/m/Y', strtotime($inscripcion->fecha)) }}</td>
                        <td class="px-4 py-2 text-sm text-gray-900">${{ number_format($inscripcion->monto, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-sm text-gray-500">No hay inscripciones para este curso.</p>
        @endif
    </div>
</div>
@endsection