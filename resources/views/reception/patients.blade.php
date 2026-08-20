@extends('layouts.reception')

@section('title', 'Patient Management')

@section('page_title', 'Patient Management')

@section('content')

<!-- Styling overrides to allow clean overflow of the dropdown menus inside the responsive container table matrix -->
<style>
    .table-responsive {
        overflow-x: auto;
        overflow-y: hidden;
    }
    .dropdown-menu {
        z-index: 1050;
    }
</style>

<div class="card table-card">

    <!-- UPDATED HEADER WITH SEARCH BAR -->
    <div class="card-header bg-white border-0 p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h5 class="mb-1">Patient Management</h5>
            <small class="text-muted">Update or delete patient records.</small>
        </div>

        <!-- SEARCH PATIENT FORM -->
        <div class="d-flex flex-grow-1 max-width-500 mx-md-4">
            <form action="{{ route('reception.patients') }}" method="GET" class="w-100 d-flex gap-2">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fa-solid fa-magnifying-glass text-muted"></i>
                    </span>
                    <input 
                        type="text" 
                        name="search" 
                        class="form-control border-start-0 bg-light" 
                        placeholder="Search by ID, First Name, Last Name..." 
                        value="{{ request('search') }}"
                    >
                    @if(request('search'))
                        <a href="{{ route('reception.patients') }}" class="btn btn-outline-secondary border-start-0 d-flex align-items-center bg-light">
                            <i class="fa-solid fa-xmark text-muted"></i>
                        </a>
                    @endif
                </div>
                <button type="submit" class="btn btn-outline-primary">Search</button>
            </form>
        </div>

        <a href="{{ route('reception.create_patient') }}" class="btn btn-primary text-nowrap">
            <i class="fa-solid fa-user-plus me-1"></i> Register Patient
        </a>
    </div>

    <div class="table-responsive" style="min-height: 350px;">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Address</th>
                    <th>DOB</th>
                    <th>Gender</th>
                    <th>Status</th> <!-- ADDED STATUS COLUMN HEADER -->
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($patients as $patient)
                    <tr>
                        <td><strong>{{ $patient->Patient_ID }}</strong></td>
                        <td>{{ $patient->Frist_name }}</td>
                        <td>{{ $patient->Last_name }}</td>
                        <td>{{ $patient->Address }}</td>
                        <td>{{ $patient->DOB }}</td>
                        <td>
                            @if(strtolower($patient->Gender) === 'male')
                                <span class="badge text-bg-primary">Male</span>
                            @elseif(strtolower($patient->Gender) === 'female')
                                <span class="badge text-bg-info">Female</span>
                            @else
                                <span class="badge text-bg-secondary">{{ $patient->Gender }}</span>
                            @endif
                        </td>
                        
                        <!-- ADDED: INTERACTIVE DROPDOWN COLUMN -->
                        <td>
                            @php
                                $latestStatusObj = $patient->statuses()->latest()->first();
                                $currentStatus = $latestStatusObj ? strtolower($latestStatusObj->Status) : 'registered';
                            @endphp

                            <div class="dropdown">
                                <button class="btn btn-sm dropdown-toggle text-start align-items-center d-flex justify-content-between 
                                    @if($currentStatus === 'registered') btn-outline-secondary 
                                    @elseif($currentStatus === 'admitted') btn-outline-danger 
                                    @elseif($currentStatus === 'completed_consultation' || $currentStatus === 'completed') btn-outline-success 
                                    @else btn-outline-dark @endif" 
                                    type="button" 
                                    id="statusDrop-{{ $patient->Patient_ID }}" 
                                    data-bs-toggle="dropdown" 
                                    aria-expanded="false" 
                                    style="min-width: 140px; border-radius: 6px;">
                                    
                                    <span>
                                        <i class="fa-solid fa-circle fa-2xs me-1"></i>
                                        {{ ucfirst($currentStatus === 'completed_consultation' ? 'Completed' : $currentStatus) }}
                                    </span>
                                </button>
                                
                                <ul class="dropdown-menu shadow-sm border-0 mt-1" aria-labelledby="statusDrop-{{ $patient->Patient_ID }}">
                                    <li>
                                        <form action="{{ route('reception.update_status', $patient->Patient_ID) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="Status" value="registered">
                                            <button type="submit" class="dropdown-item d-flex align-items-center @if($currentStatus === 'registered') active bg-light text-dark @endif">
                                                <i class="fa-solid fa-circle fa-2xs text-secondary me-2"></i> Registered
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <form action="{{ route('reception.update_status', $patient->Patient_ID) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="Status" value="admitted">
                                            <button type="submit" class="dropdown-item d-flex align-items-center @if($currentStatus === 'admitted') active bg-danger text-white @endif">
                                                <i class="fa-solid fa-circle fa-2xs text-danger me-2"></i> Admitted
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <form action="{{ route('reception.update_status', $patient->Patient_ID) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="Status" value="completed_consultation">
                                            <button type="submit" class="dropdown-item d-flex align-items-center @if($currentStatus === 'completed_consultation') active bg-success text-white @endif">
                                                <i class="fa-solid fa-circle fa-2xs text-success me-2"></i> Completed
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>

                        <td class="text-end">
                            <!-- EDIT BUTTON -->
                            <a href="{{ route('reception.edit_patient', $patient->Patient_ID) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="fa-solid fa-pen"></i>
                            </a>

                            <!-- DELETE FORM -->
                            <form action="{{ route('reception.delete_patient', $patient->Patient_ID) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this patient?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            @if(request('search'))
                                No patients match your search text "{{ request('search') }}".
                            @else
                                No patients found.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination links carry forward search keywords seamlessly -->
    <div class="p-3 d-flex justify-content-center">
        {{ $patients->appends(request()->query())->links() }}
    </div>

</div>

@endsection