<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    @if (Auth::check())
        <div class="flex h-screen">
            <aside class="w-64 bg-white shadow-md p-6">
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800">Hola, {{ Auth::user()->name }}</h2>
                </div>

                <nav class="space-y-4">
                    <a href="{{ route('restaurants.index') }}"
                        class="block px-4 py-2 rounded hover:bg-indigo-300 text-gray-700 @if (request()->routeIs('restaurants.index')) bg-indigo-200 @endif">
                        🍽 Restaurantes
                    </a>
                    <a href="{{ route('orders.index') }}"
                        class="block px-4 py-2 rounded hover:bg-indigo-300 text-gray-700 @if (request()->routeIs('orders.index')) bg-indigo-200 @endif">
                        📦 Pedidos
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="cursor: pointer;"
                            class="w-full text-left px-4 py-2 rounded hover:bg-red-300 text-red-600 hover:text-red-800">
                            🔒 Cerrar sesión
                        </button>
                    </form>
                </nav>
            </aside>

            {{-- Main content --}}
            <main class="flex-1 p-8 overflow-y-auto">
                @yield('content')
            </main>
        </div>
    @else
        <main class="flex h-screen items-center justify-center">
            @yield('content')
        </main>
    @endif
    @yield('scripts')
</body>

</html>
