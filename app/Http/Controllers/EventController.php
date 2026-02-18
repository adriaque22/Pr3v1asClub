<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::with('creator')->where('date', '>=', now()->startOfDay())->orderBy('date', 'asc')->get();
        return view('events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'date' => 'required|date',
            'image' => 'nullable|image|max:10240', // 10MB Max
            'is_premium_only' => 'nullable|boolean',
        ]);

        $user = Auth::user(); // Assuming authenticated

        // Premium check for creation limit
        if (!$user->is_premium) {
            $createdEventsCount = Event::where('creator_id', $user->id)
                ->where('date', '>=', now())
                ->count();
            
            if ($createdEventsCount >= 5) {
                return back()->with('error', 'Los usuarios no premium solo pueden crear 5 eventos activos viaja al apartado premium para obtener más.');
            }
        }

        // Only premium users can make premium-only events
        $isPremiumOnly = $request->has('is_premium_only') && $user->is_premium;

        $event = Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'date' => $request->date,
            'is_private' => $request->has('is_private'),
            'creator_id' => $user->id,
            'status' => 'scheduled',
            'is_premium_only' => $isPremiumOnly,
        ]);

        if ($request->hasFile('image')) {
            $event->addMediaFromRequest('image')->toMediaCollection('events');
        }

        return redirect()->route('events.index')->with('success', '¡Previa creada con éxito!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        if ($event->is_premium_only && (!Auth::check() || (!Auth::user()->is_premium && Auth::id() !== $event->creator_id))) {
            return redirect()->route('premium.index')->with('error', 'Este evento es exclusivo para usuarios Premium.');
        }

        $event->load(['messages.user', 'creator']);
        return view('events.show', compact('event'));
    }

    public function storeMessage(Request $request, Event $event)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $event->messages()->create([
            'content' => $request->content,
            'user_id' => Auth::id(),
        ]);

        return back();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        if ($event->creator_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $event->clearMediaCollection('events');
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Evento eliminado correctamente.');
    }

    public function join(Event $event)
    {
        $user = Auth::user();

        // Check if event is premium only
        if ($event->is_premium_only && !$user->is_premium) {
             return back()->with('error', 'Este evento es exclusivo para usuarios Premium.');
        }

        // Check join limit for non-premium
        if (!$user->is_premium) {
            $joinedEventsCount = $user->events()
                ->where('date', '>=', now())
                ->count();
            
            if ($joinedEventsCount >= 5) {
                return back()->with('error', 'Los usuarios no premium solo pueden unirse a 5 eventos activos.');
            }
        }

        if (!$event->participants()->where('user_id', $user->id)->exists()) {
            $event->participants()->attach($user->id, ['status' => 'accepted', 'role' => 'participant']);
            return back()->with('success', '¡Te has unido al evento!');
        }
        return back()->with('info', 'Ya estás en el evento.');
    }

    public function leave(Event $event)
    {
        $event->participants()->detach(Auth::id());
        return back()->with('success', 'Has salido del evento.');
    }
}
