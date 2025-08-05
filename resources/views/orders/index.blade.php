@extends('layouts.app')
@section('title', 'Mis Pedidos')
@section('content')
    <h1 class="text-2xl font-bold">Mis Pedidos</h1>
    @if ($orders->count())
        <div class="mx-auto bg-white shadow-md rounded-lg p-6">
            <table class="min-w-full bg-white">
                <thead>
                    <tr>
                        <th class="py-2 px-4 border-b">ID</th>
                        <th class="py-2 px-4 border-b">Restaurante</th>
                        <th class="py-2 px-4 border-b">Fecha</th>
                        <th class="py-2 px-4 border-b">Estado</th>
                        <th class="py-2 px-4 border-b">Total</th>
                        <th class="py-2 px-4 border-b">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td class="py-2 px-4 border-b">{{ $order->id }}</td>
                            <td class="py-2 px-4 border-b">{{ $order->restaurant->name }}</td>
                            <td class="py-2 px-4 border-b">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-2 px-4 border-b text-center"><span class="font-bold">{{ $order->status }}</span>
                            </td>
                            <td class="py-2 px-4 border-b text-center">S/ {{ number_format($order->total, 2) }}</td>
                            <td class="py-2 px-4 border-b text-center">
                                @if (in_array($order->status->value, ['pending', 'canceled']))
                                    <span class="text-gray-500">No disponible</span>
                                @else
                                    <a href="{{ route('orders.boleta', $order->id) }}"
                                        class="text-blue-500 hover:underline">Ver
                                        Boleta</a>
                                    <a href="{{ route('orders.xml', $order->id) }}"
                                        class="text-green-500 hover:underline ml-2">Ver XML</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">
                {{ $orders->links() }}
            </div>
        </div>
    @else
        <p>No tienes pedidos.</p>
    @endif
@endsection
