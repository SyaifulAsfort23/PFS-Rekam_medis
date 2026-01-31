<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Medicine extends Model
{
    protected $fillable = [
        'nama',
        'jenis',
        'harga',
        'stok',
    ];

    /**
     * Get the medical records that have this medicine.
     */
    public function medicalRecords(): BelongsToMany
    {
        return $this->belongsToMany(MedicalRecord::class, 'medical_record_medicine')
                    ->withPivot('dosis')
                    ->withTimestamps();
    }
}
