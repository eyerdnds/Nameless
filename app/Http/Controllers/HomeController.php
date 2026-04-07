<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index()
    {
        $response = Http::get('https://api.escuelajs.co/api/v1/products');

        $productos = collect($response->json())
            ->filter(function ($producto) {
                return isset($producto['images'][0]) && !empty($producto['images'][0]);
            })
            ->take(9);

        return view('home', compact('productos'));
    }
}