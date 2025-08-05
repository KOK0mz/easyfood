@extends('layouts.app')
@section('title', $restaurant->name)
@section('content')
    <div class="max-w-4xl mx-auto bg-white shadow-md rounded-lg p-6">
        <div class="flex justify-between items-center mb-4">
            <a href="{{ route('restaurants.index') }}" class="text-indigo-600 hover:text-indigo-900">← Volver a
                Restaurantes</a>
        </div>
        <h1 class="text-2xl font-bold mb-4">{{ $restaurant->name }}</h1>
        <p class="text-gray-600 mb-4">RUC: {{ $restaurant->ruc }}</p>
        <p class="text-gray-600 mb-4">{{ $restaurant->address }}</p>
        <p class="text-gray-600 mb-4">Teléfono: {{ $restaurant->phone }}</p>
        <h2 class="text-xl font-semibold mb-4">Platos disponibles</h2>
        <table class="min-w-full bg-white">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b"></th>
                    <th class="py-2 px-4 border-b">Cantidad</th>
                    <th class="py-2 px-4 border-b">Código</th>
                    <th class="py-2 px-4 border-b">Descripción</th>
                    <th class="py-2 px-4 border-b">Precio</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dishes as $index => $dish)
                    <tr>
                        <td class="py-2 px-4 border-b"><input type="checkbox" name="dishes[]" value="{{ $dish->id }}"
                                onclick="updateTotal()">
                        </td>
                        <td class="py-2 px-4 border-b">
                            <input type="number" name="quantity[]" id="quantity{{ $index }}" value="1"
                                min="1" max="10" class="w-16 border rounded px-2" onchange="updateTotal()">
                        </td>
                        <td class="py-2 px-4 border-b">{{ $dish->code }}</td>
                        <td class="py-2 px-4 border-b">{{ $dish->description }}</td>
                        <td class="py-2 px-4 border-b text-center" id="price{{ $index }}">S/
                            {{ number_format($dish->price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="py-2 px-4 border-b text-right font-bold">Total: S/ </td>
                    <td class="py-2 px-4 border-b text-center" id="total-price">0.00</td>
                </tr>
                <tr>
                    <td colspan="5" class="py-2 px-4 text-right">
                        <button type="button" id="order-button" disabled onclick="orderDishes({{ $restaurant->id }})"
                            class="bg-gray-400 text-white px-4 py-2 rounded cursor-not-allowed disabled:bg-gray-400">
                            Pedir
                        </button>
                    </td>
                </tr>
            </tfoot>
        </table>
        <div class="mt-4">
            {{ $dishes->links() }}
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('input[name="dishes[]"]');
            checkboxes.forEach((checkbox) => {
                checkbox.checked = false;
            });
        });

        function updateTotal() {
            const checkboxes = document.querySelectorAll('input[name="dishes[]"]');
            let total = 0;
            let anyChecked = false;

            checkboxes.forEach((checkbox, index) => {
                if (checkbox.checked) {
                    const priceText = document.getElementById('price' + index).innerText;
                    const price = parseFloat(priceText.replace('S/ ', ''));
                    const quantity = parseInt(document.getElementById('quantity' + index).value);
                    total += price * quantity;
                    anyChecked = true;
                }
            });

            document.getElementById('total-price').innerText = total.toFixed(2);

            const orderButton = document.getElementById('order-button');
            if (anyChecked) {
                orderButton.disabled = false;
                orderButton.classList.remove('bg-gray-400', 'cursor-not-allowed', 'disabled:bg-gray-400');
                orderButton.classList.add('bg-indigo-600', 'hover:bg-indigo-700', 'cursor-pointer');
            } else {
                orderButton.disabled = true;
                orderButton.classList.remove('bg-indigo-600', 'hover:bg-indigo-700', 'cursor-pointer');
                orderButton.classList.add('bg-gray-400', 'cursor-not-allowed', 'disabled:bg-gray-400');
            }
        }

        async function orderDishes(restaurantId) {
            const selectedDishes = Array.from(document.querySelectorAll('input[name="dishes[]"]:checked'))
                .map(checkbox => {
                    const index = Array.from(checkbox.closest('tbody').children).indexOf(checkbox.closest('tr'));
                    const quantity = parseInt(document.getElementById('quantity' + index).value);
                    return {
                        id: checkbox.value,
                        quantity
                    };
                });

            if (selectedDishes.length === 0) {
                alert('Por favor, selecciona al menos un plato para hacer un pedido.');
                return;
            }

            try {
                const response = await fetch('{{ route('orders.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        restaurant_id: restaurantId,
                        dishes: selectedDishes
                    })
                });

                if (response.ok) {
                    const data = await response.json();
                    alert('Pedido realizado con éxito. ID del pedido: ' + data.order_id);
                    window.location.href = '{{ route('orders.index') }}';
                } else {
                    const errorData = await response.json();
                    alert('Error al realizar el pedido: ' + (errorData.message || 'Error desconocido'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al realizar el pedido. Por favor, inténtalo de nuevo.');
            }
        }
    </script>
@endsection
