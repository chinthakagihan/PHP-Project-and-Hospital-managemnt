<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PatientStatus;
use Illuminate\Http\Request;

class PatientController extends Controller
{
   /**
 * Reception Dashboard
 */
public function dashboard()
{
    // Total registered patients
    $totalPatients = Patient::count();

    // Patients registered today based on created_at column
    $todayPatients = Patient::whereDate('created_at', today())->count();

    // Completed consultations (Fixed column name to uppercase Status)
    $completedConsultations = PatientStatus::where('Status', 'completed_consultation')
        ->distinct('Patient_ID')
        ->count('Patient_ID');

    // Total admissions overall
    $totalAdmissions = PatientStatus::where('Status', 'admitted')
        ->distinct('Patient_ID')
        ->count('Patient_ID');

    // FIXED: Today's admissions will now instantly recalculate when the dropdown is clicked today!
    $todayAdmissions = PatientStatus::where('Status', 'admitted')
        ->whereDate('created_at', today())
        ->distinct('Patient_ID')
        ->count('Patient_ID');

    // Patient table pagination matching your layout structure
    $patients = Patient::orderBy('Patient_ID', 'desc')->paginate(10);

    return view('reception.dashboard', compact(
        'totalPatients',
        'todayPatients',
        'completedConsultations',
        'totalAdmissions',
        'todayAdmissions',
        'patients'
    ));
}

    /**
     * Show all patients / Management Directory with Search
     */
    public function index(Request $request)
    {
        $query = Patient::query();

        // If a search keyword is provided, filter columns using SQL LIKE
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            
            $query->where(function($q) use ($searchTerm) {
                $q->where('Patient_ID', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('Frist_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('Last_name', 'LIKE', "%{$searchTerm}%");
            });
        }

        // Paginate results and maintain order
        $patients = $query->orderBy('Patient_ID', 'desc')->paginate(10);

        return view('reception.patients', compact('patients'));
    }

    /**
     * Show registration form
     */
    public function create()
    {
        return view('reception.register');
    }

    /**
     * Save new patient
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'Patient_ID' => 'required|string|max:50',
            'Frist_name' => 'required|string|max:100',
            'Last_name'  => 'required|string|max:100',
            'Address'    => 'required|string|max:255',
            'DOB'        => 'required|date',
            'Gender'     => 'required|string|max:20',
        ]);

        // Saves the patient safely to the patient table
        $patient = Patient::create($validated);

        // Created log tracking row with exact case columns matching database fields
        PatientStatus::create([
            'Patient_ID' => $patient->Patient_ID, 
            'Status'     => 'registered',         
        ]);

        return redirect()
            ->route('reception.dashboard')
            ->with('success', 'Patient registered successfully.');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $patient = Patient::findOrFail($id);

        return view('reception.edit_patient', compact('patient'));
    }

    /**
     * Update patient
     */
    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        $validated = $request->validate([
            'Frist_name' => 'required|string|max:100', 
            'Last_name'  => 'required|string|max:100',
            'Address'    => 'required|string|max:255',
            'DOB'        => 'required|date',
            'Gender'     => 'required|string|max:20',
        ]);

        // Commit changes safely to MySQL
        $patient->update($validated);

        return redirect()
            ->route('reception.dashboard')
            ->with('success', 'Patient details updated successfully.');
    }

    /**
     * Delete patient
     */
    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);

        // Delete associated patient statuses first to prevent foreign key errors
        PatientStatus::where('Patient_ID', $patient->Patient_ID)->delete();

        // Delete patient record
        $patient->delete();

        return redirect()
            ->route('reception.dashboard')
            ->with('success', 'Patient deleted successfully.');
    }
   /**
 * Update a patient's clinical status row
 */
public function updateStatus(Request $request, $id)
{
    $patient = Patient::findOrFail($id);

    $request->validate([
        'Status' => 'required|string|in:registered,admitted,completed_consultation'
    ]);

    // FIXED: Instead of create(), we find the existing row or create it if missing, then update it
    $patientStatus = PatientStatus::firstOrNew(['Patient_ID' => $patient->Patient_ID]);
    
    // Update the values
    $patientStatus->Status = $request->Status;
    
    // Explicitly update the created_at timestamp to right now so your "Admissions Today" metric updates!
    $patientStatus->created_at = now(); 
    
    $patientStatus->save();

    return redirect()
        ->back()
        ->with('success', 'Patient status and admission date updated successfully.');
}
}