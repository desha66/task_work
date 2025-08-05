<?php

namespace App\Http\Controllers\API;

use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use App\Events\OrderCreated;
use Illuminate\Http\Request;
use App\Events\OrderCancelled;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;

class OrderController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $order = Order::create([
                'customer_name' => $request->customer_name,
                'status' => 'pending',
            ]);

            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    DB::rollBack();
                    return response()->json(['message' => 'Insufficient stock for ' . $product->name], 400);
                }


                $product->stock -= $item['quantity'];
                $product->save();


                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ]);
            }

            DB::commit();

           $order->load('items.product');

$total = $order->items->sum(fn($item) => $item->price * $item->quantity);

return new OrderResource($order->load('items.product'));
event(new OrderCreated($order));



        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to create order'], 500);
        }
    }


    public function show($id)
    {
        $order = Order::with('items.product')->findOrFail($id);

       return new OrderResource($order);
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,completed,cancelled',
        ]);

        $order = Order::with('items.product')->findOrFail($id);

        if ($order->status === 'cancelled' || $order->status === 'completed') {
            return response()->json(['message' => 'Cannot update a completed or cancelled order'], 400);
        }

        if ($request->status === 'cancelled') {

            foreach ($order->items as $item) {
                $product = $item->product;
                $product->stock += $item->quantity;
                $product->save();
                $order->delete();
                event(new OrderCancelled($order));
            }
        }

        $order->update([
            'status' => $request->status,
        ]);

        return response()->json(['message' => 'Order status updated']);
    }

    // إلغاء الطلب (delete)
   public function destroy($id)
{
    $order = Order::with('items.product')->findOrFail($id);

    if ($order->status === 'completed') {
        return response()->json(['message' => 'Cannot delete a completed order'], 400);
    }

    foreach ($order->items as $item) {
        $product = $item->product;
        $product->stock += $item->quantity;
        $product->save();
    }

    $order->status = 'cancelled';
    $order->save();

    $order->delete();

    return response()->json(['message' => 'Order cancelled and soft-deleted, stock restored']);
}

    public function restore($id)
{
    $order = Order::onlyTrashed()->findOrFail($id);
    $order->restore();


    if ($order->status === 'cancelled') {
        foreach ($order->items as $item) {
            $product = $item->product;
            $product->decrement('stock', $item->quantity);
        }
    }

    return response()->json(['message' => 'Order restored successfully']);
}

}
