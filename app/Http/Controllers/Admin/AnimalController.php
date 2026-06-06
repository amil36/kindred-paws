<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use App\Models\AnimalImage;
use App\Models\AnimalTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AnimalController extends Controller
{
    public function index(Request $request)
    {
        $query = Animal::withTrashed()->with('images');

        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('breed', 'like', "%{$request->search}%");
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        $animals = $query->latest()->paginate(15)->withQueryString();
        $traits   = AnimalTrait::orderBy('name')->get();

        return view('admin.animals.index', compact('animals', 'traits'));
    }

    public function create()
    {
        $traits = AnimalTrait::orderBy('name')->get();
        return view('admin.animals.create', compact('traits'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateAnimal($request);
        $animal    = Animal::create($validated);

        $this->syncTraits($animal, $request->input('trait_ids', []));
        $this->handleImages($animal, $request);

        return redirect()->route('admin.animals.index')
            ->with('success', "Hewan {$animal->name} berhasil ditambahkan.");
    }

    public function show(Animal $animal)
    {
        $animal->load(['images', 'traits', 'applications.user']);
        return view('admin.animals.show', compact('animal'));
    }

    public function edit(Animal $animal)
    {
        $animal->load(['images', 'traits']);
        $traits = AnimalTrait::orderBy('name')->get();
        return view('admin.animals.edit', compact('animal', 'traits'));
    }

    public function update(Request $request, Animal $animal)
    {
        $validated = $this->validateAnimal($request, $animal->id);
        $animal->update($validated);

        $this->syncTraits($animal, $request->input('trait_ids', []));
        $this->handleImages($animal, $request);

        return redirect()->route('admin.animals.index')
            ->with('success', "Data {$animal->name} berhasil diperbarui.");
    }

    public function destroy(Animal $animal)
    {
        $animal->delete();
        return redirect()->route('admin.animals.index')
            ->with('success', "Hewan {$animal->name} berhasil dihapus.");
    }

    public function restore(int $id)
    {
        $animal = Animal::withTrashed()->findOrFail($id);
        $animal->restore();
        return back()->with('success', "Hewan {$animal->name} berhasil dipulihkan.");
    }

    // ─── Private Helpers ─────────────────────────────────────────────────────

    private function validateAnimal(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name'         => 'required|string|max:255',
            'type'         => 'required|in:dog,cat,other',
            'breed'        => 'required|string|max:255',
            'gender'       => 'required|in:male,female',
            'age_category' => 'required|in:puppy,young,adult,senior',
            'age_years'    => 'nullable|numeric|min:0|max:30',
            'color'        => 'nullable|string|max:100',
            'weight_kg'    => 'nullable|numeric|min:0',
            'description'  => 'nullable|string',
            'personality'  => 'nullable|string',
            'story'        => 'nullable|string',
            'vaccinated'   => 'boolean',
            'sterilized'   => 'boolean',
            'microchipped' => 'boolean',
            'child_friendly' => 'boolean',
            'pet_friendly'   => 'boolean',
            'status'       => 'required|in:available,pending,adopted',
            'badge'        => 'required|in:new_arrival,urgent,none',
            'location'     => 'nullable|string|max:255',
            'shelter_name' => 'nullable|string|max:255',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);
    }

    private function syncTraits(Animal $animal, array $traitIds): void
    {
        $animal->traits()->sync($traitIds);
    }

    private function handleImages(Animal $animal, Request $request): void
    {
        // Upload gambar baru
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                // Validasi file gambar
                if (!$file->isValid()) {
                    continue;
                }
                
                $path = $file->store("animals/{$animal->id}", 'public');
                $currentImageCount = $animal->images()->count();
                $isCover = ($index === 0 && $currentImageCount === 0);
                
                $image = $animal->images()->create([
                    'image_path' => $path,
                    'alt_text'   => $animal->name,
                    'order'      => $currentImageCount + $index,
                    'is_cover'   => $isCover,
                ]);
                
                // Jika ini gambar pertama dan belum ada cover, set sebagai cover
                if ($isCover) {
                    $animal->update(['cover_image' => $path]);
                }
            }
        }

        // Hapus gambar yang dipilih
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $img = AnimalImage::find($imageId);
                if ($img) {
                    Storage::disk('public')->delete($img->image_path);
                    $img->delete();
                }
            }
            
            // Jika cover dihapus, set cover baru dari gambar pertama yang tersisa
            $remainingImages = $animal->fresh()->images;
            if ($remainingImages->count() > 0 && !$remainingImages->contains(fn($img) => $img->is_cover)) {
                $newCover = $remainingImages->first();
                $newCover->update(['is_cover' => true]);
                $animal->update(['cover_image' => $newCover->image_path]);
            } elseif ($remainingImages->count() === 0) {
                $animal->update(['cover_image' => null]);
            }
        }
    }
}
