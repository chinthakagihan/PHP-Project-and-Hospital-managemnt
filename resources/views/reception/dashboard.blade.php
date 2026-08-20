@extends('layouts.reception') 

@section('title', 'Reception Dashboard') 

@section('page_title', 'Reception Dashboard') 

@section('content') 

<!-- ========================================================= --> 
<!-- STATISTICS --> 
<!-- ========================================================= --> 
<div class="row g-4 mb-4"> 
    <!-- Total Patients --> 
    <div class="col-xl-3 col-md-6"> 
        <div class="card stat-card h-100"> 
            <div class="card-body d-flex justify-content-between align-items-center"> 
                <div> 
                    <small class="text-muted"> Total Patients </small> 
                    <h2 class="mb-0 mt-1"> {{ $totalPatients }} </h2> 
                </div> 
                <div class="stat-icon"> 
                    <i class="fa-solid fa-users fa-lg"></i> 
                </div> 
            </div> 
        </div> 
    </div> 

    <!-- Today's Patients --> 
    <div class="col-xl-3 col-md-6"> 
        <div class="card stat-card h-100"> 
            <div class="card-body d-flex justify-content-between align-items-center"> 
                <div> 
                    <small class="text-muted"> Registered Today </small> 
                    <h2 class="mb-0 mt-1"> {{ $todayPatients }} </h2> 
                </div> 
                <div class="stat-icon"> 
                    <i class="fa-solid fa-user-plus fa-lg"></i> 
                </div> 
            </div> 
        </div> 
    </div> 

    <!-- Completed Consultation --> 
    <div class="col-xl-3 col-md-6"> 
        <div class="card stat-card h-100"> 
            <div class="card-body d-flex justify-content-between align-items-center"> 
                <div> 
                    <small class="text-muted"> Completed Consultations </small> 
                    <h2 class="mb-0 mt-1"> {{ $completedConsultations }} </h2> 
                </div> 
                <div class="stat-icon"> 
                    <i class="fa-solid fa-user-doctor fa-lg"></i> 
                </div> 
            </div> 
        </div> 
    </div> 

    <!-- Total Admissions --> 
    <div class="col-xl-3 col-md-6"> 
        <div class="card stat-card h-100"> 
            <div class="card-body d-flex justify-content-between align-items-center"> 
                <div> 
                    <small class="text-muted"> Total Admissions </small> 
                    <h2 class="mb-0 mt-1"> {{ $totalAdmissions }} </h2> 
                </div> 
                <div class="stat-icon"> 
                    <i class="fa-solid fa-bed fa-lg"></i> 
                </div> 
            </div> 
        </div> 
    </div> 
</div> 

<!-- ========================================================= --> 
<!-- TODAY ADMISSIONS --> 
<!-- ========================================================= --> 
<div class="row g-4 mb-4"> 
    <div class="col-xl-3 col-md-6"> 
        <div class="card stat-card"> 
            <div class="card-body d-flex justify-content-between align-items-center"> 
                <div> 
                    <small class="text-muted"> Admissions Today </small> 
                    <h2 class="mb-0 mt-1"> {{ $todayAdmissions }} </h2> 
                </div> 
                <div class="stat-icon"> 
                    <i class="fa-solid fa-bed-pulse fa-lg"></i> 
                </div> 
            </div> 
        </div> 
    </div>
    <!-- Today's Consultations --> 
    <div class="col-xl-3 col-md-6"> 
        <div class="card stat-card h-100"> 
            <div class="card-body d-flex justify-content-between align-items-center"> 
                <div> 
                    <small class="text-muted"> On going Consultations </small> 
                    <h2 class="mb-0 mt-1"> {{$todayconsultation}} </h2> 
                </div> 
                <div class="stat-icon"> 
                    <i class="fa-solid fa-user-plus fa-lg"></i> 
                </div> 
            </div> 
        </div> 
    </div> 
 
</div> 

<!-- ========================================================= --> 
<!-- PATIENT TABLE --> 
<!-- ========================================================= --> 
<div class="card table-card"> 
    <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center"> 
        <div> 
            <h5 class="mb-1"> Total Patients </h5> 
            <small class="text-muted"> Registered patients </small> 
        </div> 
        <a href="{{ route('reception.create_patient') }}" class="btn btn-primary"> 
            <i class="fa-solid fa-user-plus me-1"></i> Register Patient 
        </a> 
    </div> 

    <div class="table-responsive"> 
        <table class="table table-hover align-middle mb-0"> 
            <thead class="table-light"> 
                <tr> 
                    <th>Patient ID</th> 
                    <th>First Name</th> 
                    <th>Last Name</th> 
                    <th>Address</th> 
                    <th>Age</th> <!-- UPDATED FROM DOB --> 
                    <th>Gender</th> 
                    <th>Status</th> <!-- ADDED STATUS COLUMN --> 
                </tr> 
            </thead> 
            <tbody> 
                @forelse($patients as $patient) 
                    <tr> 
                        <td> 
                            <strong> {{ $patient->Patient_ID }} </strong> 
                        </td> 
                        <td> {{ $patient->Frist_name }} </td> 
                        <td> {{ $patient->Last_name }} </td> 
                        <td> {{ $patient->Address }} </td> 
                        <td> 
                            <!-- DYNAMIC AGE CALCULATION FROM DOB -->
                            {{ \Carbon\Carbon::parse($patient->DOB)->age }} Yrs
                        </td> 
                        <td> 
                            @if(strtolower($patient->Gender) === 'male') 
                                <span class="badge text-bg-primary"> Male </span> 
                            @elseif(strtolower($patient->Gender) === 'female') 
                                <span class="badge text-bg-info"> Female </span> 
                            @else 
                                <span class="badge text-bg-secondary"> {{ $patient->Gender }} </span> 
                            @endif 
                        </td> 
                        <td>
                            <!-- DYNAMIC PATIENT STATUS DISPLAY -->
                            @php
                                $latestStatus = $patient->statuses()->latest()->first();
                                $statusValue = $latestStatus ? strtolower($latestStatus->Status) : 'unknown';
                            @endphp

                            @if($statusValue === 'registered')
                                <span class="badge bg-secondary text-white">Registered</span>
                            @elseif($statusValue === 'admitted')
                                <span class="badge bg-danger text-white">Admitted</span>
                            @elseif($statusValue === 'completed_consultation')
                                <span class="badge bg-success text-white">Completed</span>
                            @else
                                <span class="badge bg-dark text-white">{{ $latestStatus->Status ?? 'N/A' }}</span>
                            @endif
                        </td>
                    </tr> 
                @empty 
                    <tr> 
                        <td colspan="7" class="text-center text-muted py-4"> 
                            No patients registered. 
                        </td> 
                    </tr> 
                @endforelse 
            </tbody> 
        </table> 
    </div> 
    
    <div class="p-3 d-flex justify-content-center"> 
        {{ $patients->links() }}
    </div> 
</div> 
@endsection