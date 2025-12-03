@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Add Discrepancy</h2>

<div class="card">
  <div class="card-body">
    <form action="{{ url('/createDiscrepancy') }}" method="post">
      @csrf
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Discrepancy ID</label>
          <input type="text" name="DiscrepancyID" class="form-control" placeholder="Enter Discrepancy ID">
        </div>
        <div class="col-md-6">
          <label class="form-label">Record ID</label>
          <input type="text" name="RecordID" class="form-control" placeholder="Enter Record ID">
        </div>
        <div class="col-md-6">
          <label class="form-label">Staff ID</label>
          <input type="text" name="StaffID" class="form-control" placeholder="Enter Staff ID">
        </div>
        <div class="col-md-6">
          <label class="form-label">Description</label>
          <input type="text" name="Description" class="form-control" placeholder="Enter Description">
        </div>
        <div class="col-md-6">
          <label class="form-label">Date Flagged</label>
          <input type="date" name="Date_Flagged" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Discrepancy Status</label>
          <input type="text" name="DiscrepancyStatus" class="form-control" placeholder="Enter Status">
        </div>
      </div>

      <div class="mt-4 d-flex justify-content-between">
        <button class="btn btn-primary">Confirm</button>
        <a href="{{ url('/viewDiscrepancy') }}" class="btn btn-outline-secondary">View Discrepancy</a>
      </div>
    </form>
  </div>
</div>
@endsection
