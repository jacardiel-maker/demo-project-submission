@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Delete Visitor Record</h2>

<div class="card">
  <div class="card-body text-center">
    <p class="fs-5">Are you sure you want to delete <strong>Record ID {{ $RecordInfo[0]->RecordID }}</strong>?</p>
    <div class="d-flex justify-content-center gap-3 mt-3">
      <a href="{{ url($RecordInfo[0]->RecordID.'/destroyRecord') }}" class="btn btn-danger">Yes</a>
      <a href="{{ url('/viewRecord') }}" class="btn btn-secondary">No</a>
    </div>
  </div>
</div>
@endsection
