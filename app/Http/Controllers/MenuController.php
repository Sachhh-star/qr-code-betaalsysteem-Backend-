<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class MenuController extends Controller
{
    public function index() {
        return Category::with('dishes.allergens')->orderBy('sort_order')->get();
    }
    //
}
