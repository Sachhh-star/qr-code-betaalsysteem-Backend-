<?php

namespace App\Http\Controllers;

use App\Http\Resources\DishResource;
use App\Models\Dish;

use Illuminate\Http\Request;

class DishController extends Controller
{
    public function updateAvailability (Request $request, Dish $dish){
        $validated = $request->validate([
            'is_available' => ['required','boolean']
        ]);

        $dish->update(['is_available' => $validated['is_available']]);

        return new DishResource($dish->load('allergens'));

    }

    //
}
