@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Add Visitor Log</h2>

<div class="card">
  <div class="card-body">
    <form action="{{ url('/createLog') }}" method="post">
      @csrf
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">VisitorLog ID</label>
          <input type="text" name="VisitorLogID" class="form-control" placeholder="Enter Log ID">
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
          <label class="form-label">Visit Date</label>
          <input type="date" name="VisitDate" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Log Date</label>
          <input type="date" name="LogDate" class="form-control">
        </div>
      </div>

      <div class="mt-4 d-flex justify-content-between">
        <button class="btn btn-primary">Confirm</button>
        <a href="{{ url('/viewLog') }}" class="btn btn-outline-secondary">View Logs</a>
      </div>
    </form>
  </div>
</div>
@endsection
