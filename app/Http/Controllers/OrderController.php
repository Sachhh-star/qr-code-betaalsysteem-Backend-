<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Dish;
use App\Models\Order;
use App\Models\RestaurantTable;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();

        $table = RestaurantTable::where('qr_token', $data['qr_token'])
            ->where('is_active', true)
            ->firstOrFail();

        $order = DB::transaction(function () use ($data, $table) {
            $order = Order::create([
                'restaurant_table_id' => $table->id,
                'status' => 'nieuw',
                'total_price' => 0,
            ]);

            $total = 0;

            foreach ($data['items'] as $item) {
                $dish = Dish::findOrFail($item['dish_id']);

                if (! $dish->is_available) {
                    abort(422, "{$dish->name} is uitverkocht.");
                }

                $order->orderItems()->create([
                    'dish_id' => $dish->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $dish->price,
                    'note' => $item['note'] ?? null,
                ]);

                $total += $dish->price * $item['quantity'];
            }

            $order->update(['total_price' => $total]);

            return $order;
        });

        return response()->json([
            'data' => [
                'id' => $order->id,
                'table_number' => $table->number,
                'status' => $order->status,
                'total_price' => $order->total_price,
            ],
        ], 201);
    }
    //
}
