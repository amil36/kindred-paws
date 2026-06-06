<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdoptionApplication;
use App\Models\Animal;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = AdoptionApplication::with(['animal', 'animal.images', 'user']);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('applicant_name', 'like', "%{$request->search}%")
                  ->orWhere('applicant_email', 'like', "%{$request->search}%")
                  ->orWhereHas('animal', fn($q) => $q->where('name', 'like', "%{$request->search}%"));
            });
        }

        $applications = $query->latest()->paginate(15)->withQueryString();

        $counts = [
            'pending'   => AdoptionApplication::where('status', 'pending')->count(),
            'reviewing' => AdoptionApplication::where('status', 'reviewing')->count(),
            'approved'  => AdoptionApplication::where('status', 'approved')->count(),
            'rejected'  => AdoptionApplication::where('status', 'rejected')->count(),
        ];

        return view('admin.applications.index', compact('applications', 'counts'));
    }

    public function show(AdoptionApplication $application)
    {
        $application->load(['animal', 'animal.images', 'user', 'reviewer']);
        return view('admin.applications.show', compact('application'));
    }

    public function approve(AdoptionApplication $application)
    {
        $application->update([
            'status'      => 'approved',
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        // Mark animal as adopted
        $application->animal->update(['status' => 'adopted']);

        // Reject all other pending applications for this animal
        AdoptionApplication::where('animal_id', $application->animal_id)
            ->where('id', '!=', $application->id)
            ->whereIn('status', ['pending', 'reviewing'])
            ->update(['status' => 'rejected', 'reviewed_at' => now(), 'reviewed_by' => auth()->id()]);

        return back()->with('success', 'Permohonan adopsi berhasil disetujui!');
    }

    public function reject(Request $request, AdoptionApplication $application)
    {
        $request->validate(['admin_notes' => 'nullable|string|max:500']);

        $application->update([
            'status'      => 'rejected',
            'admin_notes' => $request->admin_notes,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        // If this was the only pending app, make animal available again
        $otherPending = AdoptionApplication::where('animal_id', $application->animal_id)
            ->where('id', '!=', $application->id)
            ->whereIn('status', ['pending', 'reviewing'])
            ->count();

        if ($otherPending === 0) {
            $application->animal->update(['status' => 'available']);
        }

        return back()->with('success', 'Permohonan adopsi ditolak.');
    }

    public function setReviewing(AdoptionApplication $application)
    {
        $application->update(['status' => 'reviewing']);
        return back()->with('success', 'Status diubah menjadi Ditinjau.');
    }
}
