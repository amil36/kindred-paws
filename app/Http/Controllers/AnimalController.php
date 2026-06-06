<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\AnimalTrait;
use Illuminate\Http\Request;

class AnimalController extends Controller
{
    /**
     * Display catalog with filters.
     */
    public function index(Request $request)
    {
        $query = Animal::with(['images', 'traits'])->available();

        // Handle search: deteksi keyword jenis hewan
        $search = $request->search;
        if ($search) {
            $searchLower = strtolower(trim($search));
            $typeMap = [
                'anjing' => 'dog',
                'dog'    => 'dog',
                'kucing' => 'cat',
                'cat'    => 'cat',
                'lainnya' => 'other',
                'other'   => 'other',
            ];
            
            if (array_key_exists($searchLower, $typeMap)) {
                // Jika keyword adalah jenis hewan, filter berdasarkan tipe
                $query->where('type', $typeMap[$searchLower]);
            } else {
                // Jika bukan, cari di nama, breed, atau lokasi
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('breed', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%");
                });
            }
        }

        // Filter type dari sidebar (hanya jika tidak ada search yang sudah memfilter type)
        if (!$search && $request->type && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        // Age filter (checkboxes)
        if ($request->has('age') && is_array($request->age)) {
            $query->ofAge($request->age);
        }

        // Traits filter
        if ($request->trait_id) {
            $query->whereHas('traits', fn($q) => $q->where('trait_id', $request->trait_id));
        }

        // Sort
        $sort = $request->sort ?? 'latest';
        match($sort) {
            'name_asc'  => $query->orderBy('name'),
            'name_desc' => $query->orderByDesc('name'),
            'age_asc'   => $query->orderBy('age_years'),
            'age_desc'  => $query->orderByDesc('age_years'),
            'oldest'    => $query->oldest(),
            default     => $query->latest(),
        };

        $animals = $query->paginate(12)->withQueryString();
        $traits   = AnimalTrait::orderBy('name')->get();

        return view('pages.animals.index', compact('animals', 'traits'));
    }

    /**
     * Display single animal detail.
     */
    public function show(string $slug)
    {
        $animal  = Animal::with(['images', 'traits'])
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Animal::available()
            ->where('type', $animal->type)
            ->where('id', '!=', $animal->id)
            ->limit(4)
            ->get();

        return view('pages.animals.show', compact('animal', 'related'));
    }
}