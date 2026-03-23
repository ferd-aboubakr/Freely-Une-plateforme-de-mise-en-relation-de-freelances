<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        if (auth()->user()->hasRole('Admin')) {
            $missions = Mission::with('client')->latest()->paginate(10);
        } elseif (auth()->user()->hasRole('Client')) {
            $missions = Mission::where('client_id', auth()->id())->with('client')->latest()->paginate(10);
        } else {
            $missions = Mission::where('status', 'open')->with('client')->latest()->paginate(10);
        }

        return view('missions.index', compact('missions'));
    }

    public function create(): View
    {
        if (!auth()->user()->hasPermissionTo('create mission')) {
            abort(403);
        }
        
        return view('missions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (!auth()->user()->hasPermissionTo('create mission')) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'budget' => 'required|numeric|min:0',
        ]);

        Mission::create([
            'title' => $request->title,
            'description' => $request->description,
            'budget' => $request->budget,
            'client_id' => auth()->id(),
        ]);

        return redirect()->route('missions.index')->with('success', 'Mission created successfully!');
    }

    public function show(Mission $mission): View
    {
        if (!auth()->user()->hasPermissionTo('view missions')) {
            abort(403);
        }

        $mission->load(['client', 'applications.freelance']);
        
        // Check if user can view this mission
        if (!auth()->user()->hasRole('Admin') && 
            $mission->client_id !== auth()->id() && 
            $mission->status !== 'open') {
            abort(403);
        }

        return view('missions.show', compact('mission'));
    }

    public function edit(Mission $mission): View
    {
        if ($mission->client_id !== auth()->id()) {
            abort(403);
        }

        return view('missions.edit', compact('mission'));
    }

    public function update(Request $request, Mission $mission): RedirectResponse
    {
        if ($mission->client_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'budget' => 'required|numeric|min:0',
        ]);

        $mission->update($request->all());

        return redirect()->route('missions.index')->with('success', 'Mission updated successfully!');
    }

    public function destroy(Mission $mission): RedirectResponse
    {
        if ($mission->client_id !== auth()->id()) {
            abort(403);
        }

        $mission->delete();

        return redirect()->route('missions.index')->with('success', 'Mission deleted successfully!');
    }
}
