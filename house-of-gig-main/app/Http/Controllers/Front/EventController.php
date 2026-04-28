<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'event_name'       => 'required',
            'description'      => 'required',
            'event_date'       => 'required|date',
            'location'         => 'required',
            'image'            => 'nullable|image',
            'organizer_name'   => 'required',
            'organizer_email'  => 'required|email',
            'organizer_phone'  => 'required',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = $request->file('image')->getClientOriginalName();

            $event = Event::create([
                'event_name'       => $request->event_name,
                'description'      => $request->description,
                'event_date'       => $request->event_date,
                'location'         => $request->location,
                'ticket_info'      => $request->ticket_info,
                'organizer_name'   => $request->organizer_name,
                'organizer_email'  => $request->organizer_email,
                'organizer_phone'  => $request->organizer_phone,
            ]);

            $event->addMedia($request->file('image'))->toMediaCollection('event_images');
        } else {
            $event = Event::create([
                'event_name'       => $request->event_name,
                'description'      => $request->description,
                'event_date'       => $request->event_date,
                'location'         => $request->location,
                'ticket_info'      => $request->ticket_info,
                'organizer_name'   => $request->organizer_name,
                'organizer_email'  => $request->organizer_email,
                'organizer_phone'  => $request->organizer_phone,
            ]);
        }

        return back()->with('success', 'Event published successfully');
    }
}
