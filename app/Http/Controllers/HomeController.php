<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    /**
     * Toon de homepagina.
     */
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Uitgelichte producten ophalen
        |--------------------------------------------------------------------------
        | We tonen hier de nieuwste actieve producten op de homepagina.
        */
        $featuredProducts = Product::with(['category', 'user'])
            ->where('status', 'active')
            ->latest()
            ->take(6)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Categorieën ophalen
        |--------------------------------------------------------------------------
        | Deze tonen we als extra overzicht op de homepagina.
        */
        $categories = Category::latest()->get();

        return view('welcome', compact('featuredProducts', 'categories'));
    }
}