@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Add Visitor Record</h2>

<div class="card">
  <div class="card-body">
    <form action="{{ url('/createRecord') }}" method="post">
      @csrf
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Record ID</label>
          <input type="text" name="RecordID" class="form-control" placeholder="Enter Record ID">
        </div>
        <div class="col-md-6">
          <label class="form-label">Visitor ID</label>
          <input type="text" name="VisitorID" class="form-control" placeholder="Enter Visitor ID">
        </div>
        <div class="col-md-6">
          <label class="form-label">Person Being Visited</label>
          <input type="text" name="PersonBeingVisited" class="form-control" placeholder="Enter Person ID">
        </div>
        <div class="col-md-6">
          <label class="form-label">Check-in Time</label>
          <input type="time" name="Checkin" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Checkout Time (optional)</label>
          <input type="time" name="Checkout" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Record Status</label>
          <input type="text" name="RecordStatus" class="form-control" placeholder="Enter Status">
        </div>
      </div>

      <div class="mt-4 d-flex justify-content-between">
        <button class="btn btn-primary">Confirm</button>
        <a href="{{ url('/viewRecord') }}" class="btn btn-outline-secondary">View Records</a>
      </div>
    </form>
  </div>
</div>
@endsection
