@extends('layouts.reception')

@section('title', 'Edit Patient')

@section('page_title', 'Edit Patient')


@section('content')


<div class="card table-card">


    <div class="card-header bg-white border-0 p-4">

        <h5 class="mb-1">
            Update Patient
        </h5>

        <small class="text-muted">
            Patient ID: {{ $patient->Patient_ID }}
        </small>

    </div>


    <div class="card-body p-4">
        <form method="POST" action="{{ route('reception.update_patient', $patient->Patient_ID) }}">
    @csrf
    @method('PUT')

            <div class="row g-3">


                <div class="col-md-6">

                    <label class="form-label">
                        Patient ID *
                    </label>

                    <input
                        type="text"
                        name="Patient_ID"
                        class="form-control"
                        value="{{ old(
                            'Patient_ID',
                            $patient->Patient_ID
                        ) }}"
                        required
                    >

                </div>


                <div class="col-md-6">

                    <label class="form-label">
                        First Name *
                    </label>

                    <input
                        type="text"
                        name="Frist_name"
                        class="form-control"
                        value="{{ old(
                            'Frist_name',
                            $patient->Frist_name
                        ) }}"
                        required
                    >

                </div>


                <div class="col-md-6">

                    <label class="form-label">
                        Last Name *
                    </label>

                    <input
                        type="text"
                        name="Last_name"
                        class="form-control"
                        value="{{ old(
                            'Last_name',
                            $patient->Last_name
                        ) }}"
                        required
                    >

                </div>


                <div class="col-md-6">

                    <label class="form-label">
                        Date of Birth *
                    </label>

                    <input
                        type="date"
                        name="DOB"
                        class="form-control"
                        value="{{ old(
                            'DOB',
                            $patient->DOB
                        ) }}"
                        required
                    >

                </div>


                <div class="col-md-6">

                    <label class="form-label">
                        Gender *
                    </label>

                    <select
                        name="Gender"
                        class="form-select"
                        required
                    >

                        <option value="">
                            Select Gender
                        </option>

                        <option
                            value="Male"
                            @selected(
                                old(
                                    'Gender',
                                    $patient->Gender
                                ) == 'Male'
                            )
                        >
                            Male
                        </option>

                        <option
                            value="Female"
                            @selected(
                                old(
                                    'Gender',
                                    $patient->Gender
                                ) == 'Female'
                            )
                        >
                            Female
                        </option>

                        <option
                            value="Other"
                            @selected(
                                old(
                                    'Gender',
                                    $patient->Gender
                                ) == 'Other'
                            )
                        >
                            Other
                        </option>

                    </select>

                </div>


                <div class="col-12">

                    <label class="form-label">
                        Address *
                    </label>

                    <textarea
                        name="Address"
                        class="form-control"
                        rows="3"
                        required
                    >{{ old(
                        'Address',
                        $patient->Address
                    ) }}</textarea>

                </div>


            </div>


            <div class="mt-4">

                <button
                    type="submit"
                    class="btn btn-primary px-4"
                >

                    <i class="fa-solid fa-save me-1"></i>

                    Update Patient

                </button>


                <a
                    href="{{ route('reception.patients') }}"
                    class="btn btn-outline-secondary ms-2"
                >

                    Cancel

                </a>

            </div>


        </form>

    </div>

</div>


@endsection