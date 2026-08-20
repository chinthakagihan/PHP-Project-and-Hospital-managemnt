<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    // Enable timestamps since your database has created_at
    public $timestamps = true;
    protected $table = 'patient';
    protected $primaryKey = 'Patient_ID';
    
    // Disable updated_at requirement safely
    const UPDATED_AT = null; 

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'Patient_ID',
        'Frist_name', // Database snake_case field string matching your schema layout
        'Last_name',
        'Address',
        'DOB',
        'Gender',
    ];

    public function statuses()
    {
        return $this->hasMany(PatientStatus::class, 'Patient_ID', 'Patient_ID');
    }
}