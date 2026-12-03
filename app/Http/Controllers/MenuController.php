<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Http\Resources\DishResource;
use Illuminate\Http\Request;
use App\Models\Category;

class MenuController extends Controller
{
public function index() {
    return CategoryResource::collection(
        Category::with('dishes.allergens')->orderBy('sort_order')->get()
    );
}
    //
}
