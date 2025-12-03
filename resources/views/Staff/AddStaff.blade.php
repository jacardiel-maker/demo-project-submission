@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Add Staff</h2>

<div class="card">
  <div class="card-body">
    <form action="{{ url('/createStaff') }}" method="post">
      @csrf
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Staff ID</label>
          <input type="text" name="StaffID" class="form-control" placeholder="Enter Staff ID">
        </div>
        <div class="col-md-6">
          <label class="form-label">Name</label>
          <input type="text" name="Name" class="form-control" placeholder="Enter Name">
        </div>
        <div class="col-md-6">
          <label class="form-label">Role</label>
          <input type="text" name="Role" class="form-control" placeholder="Enter Role">
        </div>
      </div>

      <div class="mt-4 d-flex justify-content-between">
        <button class="btn btn-primary">Confirm</button>
        <a href="{{ url('/viewStaff') }}" class="btn btn-outline-secondary">View Staff</a>
      </div>
    </form>
  </div>
</div>
@endsection
