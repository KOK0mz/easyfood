<?php

namespace App\Listeners;

use App\Events\OrderCreated;
use App\OrderStatus;
use App\Services\SunatService;
use Greenter\See;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class ProcessOrderAfterCreation implements ShouldQueue
{
    use InteractsWithQueue;

    public $delay = 5;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderCreated $event): void
    {
        try {
            $order = $event->order;

            $order->update(['status' => OrderStatus::PROCESSING]);

            $order->load([
                'details.dish',
                'user',
                'restaurant'
            ]);

            $sunatService = new SunatService();
            $see = $sunatService->getSee();
            $boleta = $sunatService->getInvoice($order);

            $result = $see->send($boleta);

            if ($result->isSuccess()) {
                Log::info('Boleta enviada correctamente a Sunat');
            } else {
                $response['error'] = [
                    'code' => $result->getError()->getCode(),
                    'message' => $result->getError()->getMessage()
                ];
                Log::info(json_encode($response['error']));
            }
        } catch (\Exception $e) {
            Log::error('Error al enviar boleta a Sunat', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
