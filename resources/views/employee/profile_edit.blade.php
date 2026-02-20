@extends('layouts.app')

@section('content')

<style>
    .profile-card {
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        background: #fff;
    }
</style>

<div class="container">

    <div class="profile-card">

        <h3 class="mb-3 fw-bold">Edit Profile</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('password_error'))
            <div class="alert alert-danger">{{ session('password_error') }}</div>
        @endif

      <form method="POST" action="{{ route('profile.update') }}">
    @csrf
 

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="fw-semibold">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $employee->name }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-semibold">Mobile</label>
                    <input type="text" name="mobile" class="form-control" value="{{ $employee->mobile }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-semibold">Designation</label>
                    <input type="text" name="designation" class="form-control" value="{{ $employee->designation }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-semibold">Date of Birth</label>
                    <input type="date" name="dob" class="form-control" value="{{ $employee->dob }}">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="fw-semibold">Permanent Address</label>
                    <textarea name="paddress" class="form-control">{{ $employee->paddress }}</textarea>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="fw-semibold">Current Address</label>
                    <textarea name="caddress" class="form-control">{{ $employee->caddress }}</textarea>
                </div>

                <div class="col-12 mb-4">
                    <p class="text-danger"><strong>Note:</strong> Salary, PF, PAN, ESIC, Bank details cannot be edited.</p>
                </div>

            </div>

            <hr>

            {{-- CHANGE PASSWORD SECTION --}}
            <h4 class="fw-bold mb-3">Change Password</h4>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="fw-semibold">Current Password</label>
                    <input type="password" name="current_password" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="fw-semibold">New Password</label>
                    <input type="password" name="new_password" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="fw-semibold">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control">
                </div>

            </div>

            <button class="btn btn-primary mt-3">Save Changes</button>

        </form>

    </div>

</div>

@endsection
