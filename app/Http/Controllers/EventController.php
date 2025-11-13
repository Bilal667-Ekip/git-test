<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    /**
     * Affiche la liste de tous les événements.
     */
    public function index()
    {
        $events = Event::latest()->get();
        return view('events.index', compact('events'));
    }

    /**
     * Affiche le détail d'un événement.
     */
    public function show($id)
    {
        $event = Event::findOrFail($id);
        return view('events.show', compact('event'));
    }

    /**
     * Affiche le formulaire de création d'événement (organisateur uniquement).
     */
    public function create()
    {
        if (!auth()->user() || !auth()->user()->isOrganizer()) {
            abort(403, 'Accès réservé aux organisateurs.');
        }
        return view('events.create');
    }

    /**
     * Traite la création d'un événement.
     */
    public function store(Request $request)
    {
        if (!auth()->user() || !auth()->user()->isOrganizer()) {
            abort(403, 'Accès réservé aux organisateurs.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after_or_equal:start_time',
            'location' => 'nullable|string|max:255',
        ]);

        Event::create([
            'name' => $request->name,
            'description' => $request->description,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'location' => $request->location,
            'organizer_id' => auth()->id(),
        ]);

        return redirect()->route('events.index')->with('success', 'Événement créé avec succès.');
    }
}
