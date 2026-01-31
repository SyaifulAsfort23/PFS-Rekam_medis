<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    /**
     * Display a listing of all medicines (User only).
     */
    public function index()
    {
        $this->authorize('is-user');
        $medicines = Medicine::all();
        return view('medicines.index', compact('medicines'));
    }

    /**
     * Show the form for creating a new medicine (User only).
     */
    public function create()
    {
        $this->authorize('is-user');
        return view('medicines.create');
    }

    /**
     * Store a newly created medicine in database (User only).
     */
    public function store(Request $request)
    {
        $this->authorize('is-user');
        
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
        ]);

        Medicine::create($validated);

        return redirect()->route('obat.index')->with('success', 'Obat berhasil ditambahkan.');
    }

    /**
     * Display the specified medicine (User only).
     */
    public function show(Medicine $obat)
    {
        $this->authorize('is-user');
        return view('medicines.show', compact('obat'));
    }

    /**
     * Show the form for editing the specified medicine (User only).
     */
    public function edit(Medicine $obat)
    {
        $this->authorize('is-user');
        return view('medicines.edit', compact('obat'));
    }

    /**
     * Update the specified medicine in database (User only).
     */
    public function update(Request $request, Medicine $obat)
    {
        $this->authorize('is-user');
        
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
        ]);

        $obat->update($validated);

        return redirect()->route('obat.index')->with('success', 'Obat berhasil diperbarui.');
    }

    /**
     * Remove the specified medicine from database (User only).
     */
    public function destroy(Medicine $obat)
    {
        $this->authorize('is-user');
        
        $obat->delete();

        return redirect()->route('obat.index')->with('success', 'Obat berhasil dihapus.');
    }
}
