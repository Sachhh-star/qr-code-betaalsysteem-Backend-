<?php

namespace App\Http\Controllers;

use App\Models\RestaurantTable;

class TableController extends Controller
{
    public function show(string $qrToken)
    {
        $table = RestaurantTable::where('qr_token', $qrToken)
            ->where('is_active', true)
            ->firstOrFail();

        return response()->json([
            'data' => [
                'id' => $table->id,
                'number' => $table->number,
            ],
        ]);
    }
}
