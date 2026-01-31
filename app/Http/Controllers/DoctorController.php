<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Display a listing of all doctors (User only).
     */
    public function index()
    {
        $this->authorize('is-user');
        $doctors = Doctor::all();
        return view('doctors.index', compact('doctors'));
    }

    /**
     * Show the form for creating a new doctor (User only).
     */
    public function create()
    {
        $this->authorize('is-user');
        return view('doctors.create');
    }

    /**
     * Store a newly created doctor in database (User only).
     */
    public function store(Request $request)
    {
        $this->authorize('is-user');
        
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'spesialisasi' => ['required', 'string', 'max:255'],
            'nomor_sip' => ['required', 'string', 'unique:doctors'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
        ]);

        Doctor::create($validated);

        return redirect()->route('dokter.index')->with('success', 'Dokter berhasil ditambahkan.');
    }

    /**
     * Display the specified doctor (User only).
     */
    public function show(Doctor $dokter)
    {
        $this->authorize('is-user');
        return view('doctors.show', compact('dokter'));
    }

    /**
     * Show the form for editing the specified doctor (User only).
     */
    public function edit(Doctor $dokter)
    {
        $this->authorize('is-user');
        return view('doctors.edit', compact('dokter'));
    }

    /**
     * Update the specified doctor in database (User only).
     */
    public function update(Request $request, Doctor $dokter)
    {
        $this->authorize('is-user');
        
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'spesialisasi' => ['required', 'string', 'max:255'],
            'nomor_sip' => ['required', 'string', 'unique:doctors,nomor_sip,' . $dokter->id],
            'nomor_telepon' => ['required', 'string', 'max:20'],
        ]);

        $dokter->update($validated);

        return redirect()->route('dokter.index')->with('success', 'Dokter berhasil diperbarui.');
    }

    /**
     * Remove the specified doctor from database (User only).
     */
    public function destroy(Doctor $dokter)
    {
        $this->authorize('is-user');
        
        $dokter->delete();

        return redirect()->route('dokter.index')->with('success', 'Dokter berhasil dihapus.');
    }
}
