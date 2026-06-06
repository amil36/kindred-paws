<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\AdoptionApplication;

class HomeController extends Controller
{
    public function index()
    {
        $featuredAnimals = Animal::with('images')
            ->available()
            ->latest()
            ->limit(5)
            ->get();

        $stats = [
            'adopted'  => AdoptionApplication::approved()->count(),
            'shelters' => 50,
            'available' => Animal::available()->count(),
        ];

        return view('pages.home', compact('featuredAnimals', 'stats'));
    }

    public function about()
    {
        return view('pages.about');
    }
}
