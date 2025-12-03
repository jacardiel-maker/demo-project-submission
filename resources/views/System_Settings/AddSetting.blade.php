@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Add System Setting</h2>

<div class="card">
  <div class="card-body">
    <form action="{{ url('/createSetting') }}" method="post">
      @csrf
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Setting ID</label>
          <input type="text" name="SettingID" class="form-control" placeholder="Enter Setting ID">
        </div>
        <div class="col-md-6">
          <label class="form-label">Updated By (StaffID)</label>
          <input type="text" name="UpdatedBy" class="form-control" placeholder="Enter Staff ID">
        </div>
        <div class="col-md-6">
          <label class="form-label">Date Updated</label>
          <input type="date" name="DateUpdated" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Visitor Fields</label>
          <input type="text" name="Visitor_Fields" class="form-control" placeholder="Enter Visitor Fields">
        </div>
        <div class="col-md-12">
          <label class="form-label">Logging Rules</label>
          <input type="text" name="Logging_Rules" class="form-control" placeholder="Enter Logging Rules">
        </div>
      </div>

      <div class="mt-4 d-flex justify-content-between">
        <button class="btn btn-primary">Confirm</button>
        <a href="{{ url('/viewSetting') }}" class="btn btn-outline-secondary">View Settings</a>
      </div>
    </form>
  </div>
</div>
@endsection
