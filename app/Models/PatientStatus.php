<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientStatus extends Model
{
    // Force your exact table name mapping
    protected $table = 'patient_status';

    // Disable automatic timestamps if your patient_status table doesn't have them
    public $timestamps = true; 

    // FIXED: Ensure casing matches your physical database table exactly
    protected $fillable = [
        'Patient_ID', 
        'Status',
    ];
}