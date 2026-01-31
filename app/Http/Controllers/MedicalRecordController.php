<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    /**
     * Display a listing of all medical records (User only).
     */
    public function index()
    {
        $this->authorize('is-user');
        $medicalRecords = MedicalRecord::with(['patient', 'doctor', 'medicines'])->get();
        return view('medical-records.index', compact('medicalRecords'));
    }

    /**
     * Show the form for creating a new medical record (User only).
     */
    public function create()
    {
        $this->authorize('is-user');
        $patients = Patient::all();
        $doctors = Doctor::all();
        $medicines = Medicine::all();
        return view('medical-records.create', compact('patients', 'doctors', 'medicines'));
    }

    /**
     * Store a newly created medical record in database (User only).
     */
    public function store(Request $request)
    {
        $this->authorize('is-user');
        
        // Filter medicines - only keep those with ID (checked)
        $medicines = [];
        if ($request->has('medicines') && is_array($request->medicines)) {
            foreach ($request->medicines as $medicine) {
                if (!empty($medicine['id'])) {
                    $medicines[] = $medicine;
                }
            }
        }
        
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'keluhan' => ['required', 'string', 'max:500'],
            'diagnosa' => ['required', 'string', 'max:500'],
            'tgl_pemeriksaan' => ['required', 'date'],
        ]);

        $medicalRecord = MedicalRecord::create([
            'patient_id' => $validated['patient_id'],
            'doctor_id' => $validated['doctor_id'],
            'keluhan' => $validated['keluhan'],
            'diagnosa' => $validated['diagnosa'],
            'tgl_pemeriksaan' => $validated['tgl_pemeriksaan'],
        ]);

        // Attach medicines with dosage
        foreach ($medicines as $medicine) {
            if (isset($medicine['id']) && !empty($medicine['id'])) {
                $medicalRecord->medicines()->attach($medicine['id'], [
                    'dosis' => $medicine['dosis'] ?? '',
                ]);
            }
        }

        return redirect()->route('rekam-medis.index')->with('success', 'Rekam medis berhasil ditambahkan.');
    }

    /**
     * Display the specified medical record (User only).
     */
    public function show(MedicalRecord $medicalRecord)
    {
        $this->authorize('is-user');
        
        // Eager load all relationships
        if (!$medicalRecord->relationLoaded('patient')) {
            $medicalRecord->load('patient');
        }
        if (!$medicalRecord->relationLoaded('doctor')) {
            $medicalRecord->load('doctor');
        }
        if (!$medicalRecord->relationLoaded('medicines')) {
            $medicalRecord->load('medicines');
        }
        
        return view('medical-records.show', compact('medicalRecord'));
    }

    /**
     * Show the form for editing the specified medical record (User only).
     */
    public function edit(MedicalRecord $medicalRecord)
    {
        $this->authorize('is-user');
        $patients = Patient::all();
        $doctors = Doctor::all();
        $medicines = Medicine::all();
        $medicalRecord->load(['patient', 'doctor', 'medicines']);
        return view('medical-records.edit', compact('medicalRecord', 'patients', 'doctors', 'medicines'));
    }

    /**
     * Update the specified medical record in database (User only).
     */
    public function update(Request $request, MedicalRecord $medicalRecord)
    {
        $this->authorize('is-user');
        
        // Filter medicines - only keep those with ID (checked)
        $medicines = [];
        if ($request->has('medicines') && is_array($request->medicines)) {
            foreach ($request->medicines as $medicine) {
                if (!empty($medicine['id'])) {
                    $medicines[] = $medicine;
                }
            }
        }
        
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'keluhan' => ['required', 'string', 'max:500'],
            'diagnosa' => ['required', 'string', 'max:500'],
            'tgl_pemeriksaan' => ['required', 'date'],
        ]);

        $medicalRecord->update([
            'patient_id' => $validated['patient_id'],
            'doctor_id' => $validated['doctor_id'],
            'keluhan' => $validated['keluhan'],
            'diagnosa' => $validated['diagnosa'],
            'tgl_pemeriksaan' => $validated['tgl_pemeriksaan'],
        ]);

        // Sync medicines with dosage
        $medicinesToSync = [];
        foreach ($medicines as $medicine) {
            if (isset($medicine['id']) && !empty($medicine['id'])) {
                $medicinesToSync[$medicine['id']] = [
                    'dosis' => $medicine['dosis'] ?? '',
                ];
            }
        }
        $medicalRecord->medicines()->sync($medicinesToSync);

        return redirect()->route('rekam-medis.index')->with('success', 'Rekam medis berhasil diperbarui.');
    }

    /**
     * Remove the specified medical record from database (User only).
     */
    public function destroy(MedicalRecord $medicalRecord)
    {
        $this->authorize('is-user');
        
        $medicalRecord->medicines()->detach();
        $medicalRecord->delete();

        return redirect()->route('rekam-medis.index')->with('success', 'Rekam medis berhasil dihapus.');
    }
}
