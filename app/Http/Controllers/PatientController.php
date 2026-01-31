<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of all patients (User only).
     */
    public function index()
    {
        $this->authorize('is-user');
        $patients = Patient::all();
        return view('patients.index', compact('patients'));
    }

    /**
     * Show the form for creating a new patient (User only).
     */
    public function create()
    {
        $this->authorize('is-user');
        return view('patients.create');
    }

    /**
     * Store a newly created patient in database (User only).
     */
    public function store(Request $request)
    {
        $this->authorize('is-user');
        
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'usia' => ['required', 'integer', 'min:1', 'max:150'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'alamat' => ['required', 'string', 'max:500'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
        ]);

        Patient::create($validated);

        return redirect()->route('pasien.index')->with('success', 'Pasien berhasil ditambahkan.');
    }

    /**
     * Display the specified patient (User only).
     */
    public function show(Patient $pasien)
    {
        $this->authorize('is-user');
        return view('patients.show', compact('pasien'));
    }

    /**
     * Show the form for editing the specified patient (User only).
     */
    public function edit(Patient $pasien)
    {
        $this->authorize('is-user');
        return view('patients.edit', compact('pasien'));
    }

    /**
     * Update the specified patient in database (User only).
     */
    public function update(Request $request, Patient $pasien)
    {
        $this->authorize('is-user');
        
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'usia' => ['required', 'integer', 'min:1', 'max:150'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'alamat' => ['required', 'string', 'max:500'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
        ]);

        $pasien->update($validated);

        return redirect()->route('pasien.index')->with('success', 'Pasien berhasil diperbarui.');
    }

    /**
     * Remove the specified patient from database (User only).
     */
    public function destroy(Patient $pasien)
    {
        $this->authorize('is-user');
        
        $pasien->delete();

        return redirect()->route('pasien.index')->with('success', 'Pasien berhasil dihapus.');
    }
}
