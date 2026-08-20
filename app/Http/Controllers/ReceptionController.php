<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PatientStatus;
use Illuminate\Http\Request;

class ReceptionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Reception Dashboard
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        /*
        |--------------------------------------------------------------------------
        | Total Patients
        |--------------------------------------------------------------------------
        */

        $totalPatients = Patient::count();


        /*
        |--------------------------------------------------------------------------
        | Patients Registered Today
        |--------------------------------------------------------------------------
        |
        | We use the patient_status table because the original
        | patient table does not have created_at.
        |
        */

        $todayPatients = PatientStatus::where(
            'Status',
            'Registered'
        )
        ->whereDate('created_at', today())
        ->count();


        /*
        |--------------------------------------------------------------------------
        | Completed Consultations
        |--------------------------------------------------------------------------
        */

        $completedConsultations = PatientStatus::where(
            'Status',
            'Consultation Completed'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | Total Admissions
        |--------------------------------------------------------------------------
        */

        $totalAdmissions = PatientStatus::where(
            'Status',
            'Admitted'
        )->count();
/*
        |--------------------------------------------------------------------------
        | Today's On going Consultations
        |--------------------------------------------------------------------------
        */

        $todayconsultation = PatientStatus::where(
            'Status',
            'Consultations'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | Today's Admissions
        |--------------------------------------------------------------------------
        */

        $todayAdmissions = PatientStatus::where(
            'Status',
            'Admitted'
        )
        ->whereDate('created_at', today())
        ->count();

        /*
        |--------------------------------------------------------------------------
        | Patient Table
        |--------------------------------------------------------------------------
        */

        $patients = Patient::orderBy(
            'Patient_ID',
            'desc'
        )->paginate(10);


        return view(
            'reception.dashboard',
            compact(
                'totalPatients',
                'todayPatients',
                'completedConsultations',
                'totalAdmissions',
                'todayAdmissions',
                'patients'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Register Patient Page
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('reception.register');
    }


    /*
    |--------------------------------------------------------------------------
    | Register Patient
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([

            'Patient_ID' => [
                'required',
                'string',
                'max:50',
                'unique:patient,Patient_ID'
            ],

            'Frist_name' => [
                'required',
                'string',
                'max:100'
            ],

            'Last_name' => [
                'required',
                'string',
                'max:100'
            ],

            'Address' => [
                'required',
                'string',
                'max:255'
            ],

            'DOB' => [
                'required',
                'date'
            ],

            'Gender' => [
                'required',
                'string',
                'max:20'
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | Create Patient
        |--------------------------------------------------------------------------
        */

        $patient = Patient::create($validated);


        /*
        |--------------------------------------------------------------------------
        | Create Patient Status
        |--------------------------------------------------------------------------
        */

        PatientStatus::create([
            'Patient_ID' => $patient->Patient_ID,
            'Status' => 'Registered',
        ]);


        return redirect()
            ->route('reception.dashboard')
            ->with(
                'success',
                'Patient registered successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Patient Management
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $patients = Patient::orderBy(
            'Patient_ID',
            'desc'
        )->paginate(15);


        return view(
            'reception.patients',
            compact('patients')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Edit Patient
    |--------------------------------------------------------------------------
    */

    public function edit($Patient_ID)
    {
        $patient = Patient::findOrFail($Patient_ID);

        return view(
            'reception.edit_patient',
            compact('patient')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Update Patient
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        $Patient_ID
    ) {

        $patient = Patient::findOrFail($Patient_ID);


        $validated = $request->validate([

            'Patient_ID' => [
                'required',
                'string',
                'max:50',
                'unique:patient,Patient_ID,' .
                $patient->Patient_ID .
                ',Patient_ID'
            ],

            'Frist_name' => [
                'required',
                'string',
                'max:100'
            ],

            'Last_name' => [
                'required',
                'string',
                'max:100'
            ],

            'Address' => [
                'required',
                'string',
                'max:255'
            ],

            'DOB' => [
                'required',
                'date'
            ],

            'Gender' => [
                'required',
                'string',
                'max:20'
            ],

        ]);


        $oldPatientId = $patient->Patient_ID;


        $patient->update($validated);


        /*
        |--------------------------------------------------------------------------
        | If Patient ID changed, update status records too
        |--------------------------------------------------------------------------
        */

        if ($oldPatientId != $patient->Patient_ID) {

            PatientStatus::where(
                'Patient_ID',
                $oldPatientId
            )->update([
                'Patient_ID' => $patient->Patient_ID
            ]);
        }


        return redirect()
            ->route('reception.patients')
            ->with(
                'success',
                'Patient details updated successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Delete Patient
    |--------------------------------------------------------------------------
    */

    public function destroy($Patient_ID)
    {
        $patient = Patient::findOrFail($Patient_ID);


        /*
        |--------------------------------------------------------------------------
        | Delete patient status history first
        |--------------------------------------------------------------------------
        */

        PatientStatus::where(
            'Patient_ID',
            $patient->Patient_ID
        )->delete();


        $patient->delete();


        return redirect()
            ->route('reception.patients')
            ->with(
                'success',
                'Patient deleted successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Change Patient Status
    |--------------------------------------------------------------------------
    */

    public function updateStatus(
        Request $request,
        $Patient_ID
    ) {

        $request->validate([

            'Status' => [
                'required',
                'in:Registered,Consultation Completed,Admitted,Discharged'
            ],

        ]);


        $patient = Patient::findOrFail($Patient_ID);


        PatientStatus::create([

            'Patient_ID' => $patient->Patient_ID,

            'Status' => $request->Status,

        ]);


        return back()->with(
            'success',
            'Patient status updated successfully.'
        );
        Route::post(
    '/reception/patients/{Patient_ID}/status',
    [ReceptionController::class, 'updateStatus']
)->name('reception.patients.status');
    }
    
}