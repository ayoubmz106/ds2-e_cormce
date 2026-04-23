<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Notifications\OrderStatusNotification;
use Illuminate\Http\Request;

class OrderApiController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
                       ->with('items.product')
                       ->latest()
                       ->get();

        return response()->json($orders->map(fn($o) => [
            'id'          => $o->id,
            'status'      => $o->status,
            'total_price' => $o->total_price,
            'date'        => $o->created_at->format('d/m/Y'),
            'items'       => $o->items->map(fn($i) => [
                'product'  => $i->product->title,
                'quantity' => $i->quantity,
                'price'    => $i->price,
            ]),
        ]));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'             => 'required|array|min:1',
            'items.*.product_id'=> 'required|exists:products,id',
            'items.*.quantity'  => 'required|integer|min:1',
            'items.*.price'     => 'required|numeric|min:0',
        ]);

        $total = array_sum(array_map(
            fn($i) => $i['price'] * $i['quantity'],
            $request->items
        ));

        $order = Order::create([
            'user_id'     => $request->user()->id,
            'total_price' => $total,
            'status'      => 'en_attente',
        ]);

        foreach ($request->items as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
            ]);
        }

        $request->user()->notify(new OrderStatusNotification(
            $order,
            '🎉 Votre commande #' . $order->id . ' a été passée avec succès !'
        ));

        return response()->json([
            'message'  => 'Commande créée avec succès !',
            'order_id' => $order->id,
            'total'    => $total,
            'status'   => 'en_attente',
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $order = Order::where('user_id', $request->user()->id)
                      ->with('items.product')
                      ->findOrFail($id);

        return response()->json([
            'id'          => $order->id,
            'status'      => $order->status,
            'total_price' => $order->total_price,
            'date'        => $order->created_at->format('d/m/Y'),
            'items'       => $order->items->map(fn($i) => [
                'product'  => $i->product->title,
                'quantity' => $i->quantity,
                'price'    => $i->price,
            ]),
        ]);
    }
}