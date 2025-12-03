@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Add Account</h2>

<div class="card">
  <div class="card-body">
    <form action="{{ url('/registerUser') }}" method="post">
      @csrf
      {{-- Hidden input to indicate source --}}
      <input type="hidden" name="source" value="dashboard"> 
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Name</label>
          <input type="text" name="Name" class="form-control" placeholder="Enter Staff Name" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Username</label>
          <input type="text" name="Username" class="form-control" placeholder="Enter Username" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Password</label>
          <input type="password" name="Password" class="form-control" placeholder="Enter Password" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Role</label>
          <select name="Role" class="form-select" required>
            <option value="Reception">Reception</option>
            <option value="Security">Security</option>
            <option value="Admin">Admin</option>
          </select>
        </div>
      </div>

      <div class="mt-4 d-flex justify-content-between">
        <button class="btn btn-primary">Confirm</button>
        <a href="{{ url('/viewAccount') }}" class="btn btn-outline-secondary">View Account</a>
      </div>
    </form>
  </div>
</div>
@endsection
