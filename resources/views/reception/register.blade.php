@extends('layouts.reception')

@section('title', 'Register Patient')

@section('page_title', 'Register Patient')


@section('content')


<div class="card table-card">

    <div class="card-header bg-white border-0 p-4">

        <h5 class="mb-1">
            Register New Patient
        </h5>

        <small class="text-muted">
            Enter patient information below.
        </small>

    </div>


    <div class="card-body p-4">

        <form
            method="POST"
            action="{{ route('reception.patient.store') }}"
        >

            @csrf


            <div class="row g-3">


                <!-- Patient ID -->

                <div class="col-md-6">

                    <label class="form-label">
                        Patient ID *
                    </label>

                    <input
                        type="text"
                        name="Patient_ID"
                        class="form-control"
                        value="{{ old('Patient_ID') }}"
                        placeholder="Enter patient ID"
                        required
                    >

                </div>


                <!-- First Name -->

                <div class="col-md-6">

                    <label class="form-label">
                        First Name *
                    </label>

                    <input
                        type="text"
                        name="Frist_name"
                        class="form-control"
                        value="{{ old('Frist_name') }}"
                        placeholder="Enter first name"
                        required
                    >

                </div>


                <!-- Last Name -->

                <div class="col-md-6">

                    <label class="form-label">
                        Last Name *
                    </label>

                    <input
                        type="text"
                        name="Last_name"
                        class="form-control"
                        value="{{ old('Last_name') }}"
                        placeholder="Enter last name"
                        required
                    >

                </div>


                <!-- DOB -->

                <div class="col-md-6">

                    <label class="form-label">
                        Date of Birth *
                    </label>

                    <input
                        type="date"
                        name="DOB"
                        class="form-control"
                        value="{{ old('DOB') }}"
                        required
                    >

                </div>


                <!-- Gender -->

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

                        <option value="Male">
                            Male
                        </option>

                        <option value="Female">
                            Female
                        </option>

                        <option value="Other">
                            Other
                        </option>

                    </select>

                </div>


                <!-- Address -->

                <div class="col-12">

                    <label class="form-label">
                        Address *
                    </label>

                    <textarea
                        name="Address"
                        class="form-control"
                        rows="3"
                        placeholder="Enter patient address"
                        required
                    >{{ old('Address') }}</textarea>

                </div>


            </div>


            <div class="mt-4">

                <button
                    type="submit"
                    class="btn btn-primary px-4"
                >

                    <i class="fa-solid fa-user-plus me-1"></i>

                    Register Patient

                </button>


                <a
                    href="{{ route('reception.dashboard') }}"
                    class="btn btn-outline-secondary ms-2"
                >

                    Cancel

                </a>

            </div>


        </form>

    </div>

</div>

@endsection