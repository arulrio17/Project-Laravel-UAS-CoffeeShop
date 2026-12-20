<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'featured' => Product::with('category')->available()->where('is_featured', true)->orderBy('id')->take(3)->get(),
            'quotes' => config('studio.quotes'),
            'hours' => config('studio.hours'),
        ]);
    }

    public function menu()
    {
        return view('pages.menu', [
            'menu' => Product::with('category')->available()->orderBy('category_id')->orderBy('price')->orderBy('name')->get(),
            'categories' => ['semua' => 'Semua'] + Category::orderBy('name')->pluck('name', 'slug')->all(),
            'hours' => config('studio.hours'),
        ]);
    }

    public function about()
    {
        return view('pages.about', ['hours' => config('studio.hours')]);
    }

    public function contact()
    {
        return view('pages.contact', [
            'hours' => config('studio.hours'),
            'address' => config('studio.address'),
            'phone' => config('studio.phone'),
        ]);
    }
}
