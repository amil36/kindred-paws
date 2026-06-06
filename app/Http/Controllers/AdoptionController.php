<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Models\Animal;
use Illuminate\Http\Request;

class AdoptionController extends Controller
{
    /**
     * Show adoption form for a specific animal.
     */
    public function create(string $slug)
    {
        $animal = Animal::where('slug', $slug)->available()->firstOrFail();
        return view('pages.adoption.create', compact('animal'));
    }

    /**
     * Store adoption application.
     */
    public function store(Request $request, string $slug)
    {
        $animal = Animal::where('slug', $slug)->available()->firstOrFail();

        $validated = $request->validate([
            // Step 1
            'applicant_name'     => 'required|string|max:255',
            'applicant_email'    => 'required|email|max:255',
            'applicant_phone'    => 'required|string|max:20',
            'applicant_address'  => 'required|string',
            'applicant_city'     => 'nullable|string|max:100',
            'applicant_province' => 'nullable|string|max:100',
            // Step 2
            'home_type'                => 'required|in:house,apartment,boarding,other',
            'has_yard'                 => 'boolean',
            'has_other_pets'           => 'boolean',
            'other_pets_description'   => 'nullable|string',
            'pet_friendly_environment' => 'boolean',
            'environment_description'  => 'nullable|string',
            // Step 3
            'adoption_reason'    => 'required|string|min:20',
            'agreed_to_terms'    => 'required|accepted',
            'agreed_to_followup' => 'boolean',
        ]);

        // Check for duplicate pending application
        $existing = AdoptionApplication::where('animal_id', $animal->id)
            ->where('applicant_email', $validated['applicant_email'])
            ->whereIn('status', ['pending', 'reviewing'])
            ->exists();

        if ($existing) {
            return back()->withErrors(['applicant_email' => 'Anda sudah memiliki permohonan aktif untuk hewan ini.']);
        }

        $application = AdoptionApplication::create(array_merge($validated, [
            'user_id'   => auth()->id(),
            'animal_id' => $animal->id,
            'has_yard'                 => $request->boolean('has_yard'),
            'has_other_pets'           => $request->boolean('has_other_pets'),
            'pet_friendly_environment' => $request->boolean('pet_friendly_environment'),
            'agreed_to_followup'       => $request->boolean('agreed_to_followup'),
        ]));

        // Mark animal as pending
        $animal->update(['status' => 'pending']);

        return redirect()->route('adoption.success', $application->id)
            ->with('success', 'Permohonan adopsi berhasil dikirim!');
    }

    /**
     * Show success page.
     */
    public function success(AdoptionApplication $application)
    {
        return view('pages.adoption.success', compact('application'));
    }
}
