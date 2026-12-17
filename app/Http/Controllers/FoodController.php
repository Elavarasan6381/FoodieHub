<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\View\View;

class FoodController extends Controller
{
    public function index(): View
    {
        return view('menu', [
            'foods' => Food::where('available', true)->latest()->get(),
        ]);
    }
}
