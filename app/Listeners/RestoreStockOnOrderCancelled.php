<?php

namespace App\Listeners;

use App\Events\OrderCancelled;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class RestoreStockOnOrderCancelled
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
   public function handle(OrderCancelled $event): void
    {
        foreach ($event->order->items as $item) {
            $product = $item->product;
            $product->increment('stock', $item->quantity);
        }
    }
}
