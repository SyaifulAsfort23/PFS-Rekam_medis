<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MedicalRecord extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'keluhan',
        'diagnosa',
        'tgl_pemeriksaan',
    ];

    protected $casts = [
        'tgl_pemeriksaan' => 'date',
    ];

    /**
     * Get the patient for the medical record (One-to-One).
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Get the doctor for the medical record (One-to-One).
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Get the medicines for the medical record (One-to-Many).
     */
    public function medicines(): BelongsToMany
    {
        return $this->belongsToMany(Medicine::class, 'medical_record_medicine')
                    ->withPivot('dosis')
                    ->withTimestamps();
    }
}
