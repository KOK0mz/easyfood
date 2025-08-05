<?php

namespace App\Http\Controllers;

use App\Events\OrderCreated;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Dish;
use App\Models\Order;
use App\Services\SunatService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->orderByDesc("created_at")
            ->paginate(10);
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request)
    {
        try {
            $dishIds = $request->input('dishes.*.id', []);
            $quantities = $request->input('dishes.*.quantity', []);

            if (empty($dishIds)) {
                return response()->json([
                    'message' => 'No se han seleccionado platos válidos.'
                ], 400);
            }

            $dishes = Dish::whereIn('id', $dishIds)->get();

            if ($dishes->isEmpty()) {
                return response()->json([
                    'message' => 'No se han seleccionado platos válidos.'
                ], 400);
            }

            $lastCorrelative = Order::where('restaurant_id', $request->input('restaurant_id'))
                ->latest()
                ->first()?->correlative ?? '0000';

            DB::beginTransaction();
            $order = Order::create([
                'user_id' => auth()->id(),
                'restaurant_id' => $request->input('restaurant_id'),
                'correlative' => str_pad((int) $lastCorrelative + 1, 4, '0', STR_PAD_LEFT),
                'total' => 0,
            ]);

            $total = 0;

            // Procesar cada plato individualmente
            foreach ($dishes as $index => $dish) {
                $quantity = isset($quantities[$index]) ? (int) $quantities[$index] : 1;
                $subtotal = $dish->price * $quantity;
                $total += $subtotal;

                $order->details()->create([
                    'dish_id' => $dish->id,
                    'quantity' => $quantity,
                    'unit_price' => $dish->price,
                    'total' => $subtotal,
                ]);
            }

            // Actualizar el total del pedido
            $order->update(['total' => $total]);
            DB::commit();

            event(new OrderCreated($order));

            return response()->json([
                'message' => 'Orden creada con éxito',
                'order_id' => $order->id
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), [
                'restaurant_id' => $request->input('restaurant_id'),
                'dishes' => $request->input('dishes', [])
            ]);
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    /* public function update(UpdateOrderRequest $request, Order $order)
    {
        //
    } */

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }

    public function boleta(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'No tienes permiso para ver esta orden.'
            ], 403);
        }

        $order->load(['details.dish', 'user', 'restaurant']);

        $pdf = App::make('dompdf.wrapper');
        $boleta = (new SunatService())->getInvoice($order);

        $pdf->loadView('orders.pdfs.boleta', compact([
            'boleta'
        ]));
        return $pdf->stream('boleta.pdf');
    }

    public function xml(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'No tienes permiso para ver esta orden.'
            ], 403);
        }

        $see = (new SunatService())->getSee();

        $order->load(['details.dish', 'user', 'restaurant']);

        $boleta = (new SunatService())->getInvoice($order);
        $xml = $see->getXmlSigned($boleta);

        return response($xml, 200, [
            'Content-Type' => 'application/xml',
            'Content-Disposition' => 'attachment; filename="' . $boleta->getName() . '.xml"'
        ]);
    }
}
