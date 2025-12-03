@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Edit Discrepancy</h2>

<div class="card">
  <div class="card-body">
    <form action="{{ url($DiscrepancyInfo[0]->DiscrepancyID.'/updateDiscrepancy') }}" method="post">
      @csrf
      <div class="mb-3">
        <label class="form-label">Description</label>
        <input type="text" name="Description" class="form-control" value="{{ $DiscrepancyInfo[0]->Description }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Date Flagged</label>
        <input type="date" name="Date_Flagged" class="form-control" value="{{ $DiscrepancyInfo[0]->Date_Flagged }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Discrepancy Status</label>
        <input type="text" name="DiscrepancyStatus" class="form-control" value="{{ $DiscrepancyInfo[0]->DiscrepancyStatus }}" required>
      </div>
      <div class="d-grid">
        <button class="btn btn-success">Confirm</button>
      </div>
      <div class="mt-2">
        <a href="{{ url('/viewDiscrepancy') }}" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
