<?php

namespace App\Http\Controllers;

use App\Models\RestaurantTable;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class TableController extends Controller
{
    function index () {
        return response()->json([
            'data' => RestaurantTable::orderBy('number')->get(['id', 'number']),
        ]);
    }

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

        public function qr(RestaurantTable $table)
    {
        $url = config('app.frontend_url') . '/tafel/' . $table->qr_token;

        $options = new QROptions(['outputBase64' => false]);
        $svg = (new QRCode($options))->render($url);

        return response($svg)->header('Content-Type', 'image/svg+xml');
    }
}
