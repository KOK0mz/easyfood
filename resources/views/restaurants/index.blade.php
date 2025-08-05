@extends('layouts.app')
@section('title', 'Restaurantes')
@section('content')
    <h1 class="text-2xl font-bold mb-4">Restaurantes</h1>
    <div class="mx-auto bg-white shadow-md rounded-lg p-6">
        <table class="min-w-full bg-white">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b">Nombre</th>
                    <th class="py-2 px-4 border-b">RUC</th>
                    <th class="py-2 px-4 border-b">Dirección</th>
                    <th class="py-2 px-4 border-b">Teléfono</th>
                    <th class="py-2 px-4 border-b">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($restaurants as $restaurant)
                    <tr>
                        <td class="py-2 px-4 border-b">{{ $restaurant->name }}</td>
                        <td class="py-2 px-4 border-b">{{ $restaurant->ruc }}</td>
                        <td class="py-2 px-4 border-b">{{ $restaurant->address }}</td>
                        <td class="py-2 px-4 border-b">{{ $restaurant->phone }}</td>
                        <td class="py-2 px-4 border-b text-center">
                            <a href="{{ route('restaurants.show', $restaurant) }}"
                                class="text-indigo-600 hover:text-indigo-900">Ver</a>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">
            {{ $restaurants->links() }}
        </div>
    </div>
@endsection
