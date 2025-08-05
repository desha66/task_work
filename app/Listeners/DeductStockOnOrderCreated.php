<?php

namespace App\Listeners;

use App\Events\OrderCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class DeductStockOnOrderCreated
{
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
        foreach ($event->order->items as $item) {
            $product = $item->product;
            $product->decrement('stock', $item->quantity);
        }
    }
}
