<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Kategori;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::all();
        return view('admin.event.index', compact('events'));
    }

    public function create()
    {
        return view('admin.event.create');
    }

    public function store(Request $request)
    {
        Event::create($request->validate([
            'judul' => 'required|string',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string',
            'tanggal_waktu' => 'required|datetime',
            'gambar' => 'nullable|image',
            'kategori_id' => 'required|exists:kategoris,id',
        ]));

        return redirect()->route('admin.events.index')->with('success', 'Event created successfully');
    }

    public function show(Event $event)
    {
        $event->load(['tikets', 'kategori', 'user']);
        $categories = Kategori::all();
        $tickets = $event->tikets;
        return view('admin.event.show', compact('event', 'categories', 'tickets'));
    }

    public function edit(Event $event)
    {
        return view('admin.event.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $event->update($request->validate([
            'judul' => 'required|string',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string',
            'tanggal_waktu' => 'required|datetime',
            'gambar' => 'nullable|image',
            'kategori_id' => 'required|exists:kategoris,id',
        ]));

        return redirect()->route('admin.events.index')->with('success', 'Event updated successfully');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Event deleted successfully');    }
}