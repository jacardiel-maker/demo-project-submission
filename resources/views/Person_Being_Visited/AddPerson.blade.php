@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Add Person Being Visited</h2>

<div class="card">
  <div class="card-body">
    <form action="{{ url('/createPerson') }}" method="post">
      @csrf
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Person ID</label>
          <input type="text" name="PersonID" class="form-control" placeholder="Enter Person ID">
        </div>
        <div class="col-md-6">
          <label class="form-label">Name</label>
          <input type="text" name="Name" class="form-control" placeholder="Enter Name">
        </div>
        <div class="col-md-6">
          <label class="form-label">Department</label>
          <input type="text" name="Department" class="form-control" placeholder="Enter Department">
        </div>
      </div>

      <div class="mt-4 d-flex justify-content-between">
        <button class="btn btn-primary">Confirm</button>
        <a href="{{ url('/viewPerson') }}" class="btn btn-outline-secondary">View Person</a>
      </div>
    </form>
  </div>
</div>
@endsection
