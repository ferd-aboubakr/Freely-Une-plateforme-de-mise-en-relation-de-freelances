<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Mission;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create(Mission $mission): View
    {
        if (!auth()->user()->hasPermissionTo('apply to mission')) {
            abort(403);
        }

        // Check if mission is open and user hasn't applied yet
        if ($mission->status !== 'open' || 
            $mission->applications()->where('freelance_id', auth()->id())->exists()) {
            abort(403);
        }

        return view('applications.create', compact('mission'));
    }

    public function store(Request $request, Mission $mission): RedirectResponse
    {
        if (!auth()->user()->hasPermissionTo('apply to mission')) {
            abort(403);
        }

        if ($mission->status !== 'open' || 
            $mission->applications()->where('freelance_id', auth()->id())->exists()) {
            abort(403);
        }

        $request->validate([
            'proposal' => 'required|string',
            'proposed_budget' => 'required|numeric|min:0',
        ]);

        Application::create([
            'proposal' => $request->proposal,
            'proposed_budget' => $request->proposed_budget,
            'mission_id' => $mission->id,
            'freelance_id' => auth()->id(),
        ]);

        return redirect()->route('missions.show', $mission)->with('success', 'Application submitted successfully!');
    }

    public function myApplications(): View
    {
        $applications = Application::where('freelance_id', auth()->id())
            ->with('mission')
            ->latest()
            ->paginate(10);

        return view('applications.my-applications', compact('applications'));
    }

    public function missionApplications(Mission $mission): View
    {
        if ($mission->client_id !== auth()->id() && !auth()->user()->hasRole('Admin')) {
            abort(403);
        }

        $applications = $mission->applications()->with('freelance')->latest()->get();

        return view('applications.mission-applications', compact('mission', 'applications'));
    }
}
