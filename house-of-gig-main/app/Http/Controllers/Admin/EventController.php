<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest()->get();
        return view('admin.events.index', compact('events'));
    }

    public function destroy($id)
    {
        Event::findOrFail($id)->delete();
        return back()->with('success', 'Event deleted successfully');
    }
    public function show($id)
    {
        $event = Event::findOrFail($id); 
        return view('admin.events.show', compact('event')); 
    }
}
