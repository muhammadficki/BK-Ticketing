<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipeTiket;
use Illuminate\Http\Request;

class TipeTicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tipeTikets = TipeTiket::paginate(15);
        return view('admin.tipe-ticket.index', compact('tipeTikets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tipe-ticket.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255|unique:tipe_tickets',
        ]);

        TipeTiket::create($validatedData);

        return redirect()->route('admin.tipe-tickets.index')->with('success', 'Tipe Tiket berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tipeTiket = TipeTiket::findOrFail($id);
        return view('admin.tipe-ticket.edit', compact('tipeTiket'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tipeTiket = TipeTiket::findOrFail($id);

        $validatedData = $request->validate([
            'nama' => 'required|string|max:255|unique:tipe_tickets,nama,' . $id,
        ]);

        $tipeTiket->update($validatedData);

        return redirect()->route('admin.tipe-tickets.index')->with('success', 'Tipe Tiket berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tipeTiket = TipeTiket::findOrFail($id);
        $tipeTiket->delete();

        return redirect()->route('admin.tipe-tickets.index')->with('success', 'Tipe Tiket berhasil dihapus.');
    }
}
