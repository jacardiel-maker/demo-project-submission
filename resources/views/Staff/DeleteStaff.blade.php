@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Delete Staff</h2>

<div class="card">
  <div class="card-body text-center">
    <p class="fs-5">Are you sure you want to delete <strong>Staff ID {{ $StaffInfo[0]->StaffID }}</strong>?</p>
    <div class="d-flex justify-content-center gap-3 mt-3">
      <a href="{{ url($StaffInfo[0]->StaffID.'/destroyStaff') }}" class="btn btn-danger">Yes</a>
      <a href="{{ url('/viewStaff') }}" class="btn btn-secondary">No</a>
    </div>
  </div>
</div>
@endsection
