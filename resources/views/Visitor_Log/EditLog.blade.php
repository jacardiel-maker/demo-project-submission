@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Edit Visitor Log</h2>

<div class="card">
  <div class="card-body">
    <form action="{{ url($LogInfo[0]->VisitorLogID.'/updateLog') }}" method="post">
      @csrf
      <div class="mb-3">
        <label class="form-label">Visit Date</label>
        <input type="date" name="VisitDate" class="form-control" value="{{ $LogInfo[0]->VisitDate }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Log Date</label>
        <input type="date" name="LogDate" class="form-control" value="{{ $LogInfo[0]->LogDate }}" required>
      </div>
      <div class="d-grid">
        <button class="btn btn-success">Confirm</button>
      </div>
      <div class="mt-2">
        <a href="{{ url('/viewLog') }}" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
