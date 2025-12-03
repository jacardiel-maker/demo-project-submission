@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Delete Discrepancy</h2>

<div class="card">
  <div class="card-body text-center">
    <p class="fs-5">Are you sure you want to delete <strong>Discrepancy ID {{ $DiscrepancyInfo[0]->DiscrepancyID }}</strong>?</p>
    <div class="d-flex justify-content-center gap-3 mt-3">
      <a href="{{ url($DiscrepancyInfo[0]->DiscrepancyID.'/destroyDiscrepancy') }}" class="btn btn-danger">Yes</a>
      <a href="{{ url('/viewDiscrepancy') }}" class="btn btn-secondary">No</a>
    </div>
  </div>
</div>
@endsection
