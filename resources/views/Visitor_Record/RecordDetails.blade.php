@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Visitor Record Details of Record ID {{ $RecordInfo[0]->RecordID }}</h2>

<div class="card">
  <div class="card-body">
    <form action="" method="post">
      @csrf
      <div class="mb-3">
        <label class="form-label">Check-in Time</label>
        <input type="time" name="Checkin" class="form-control" value="{{ $RecordInfo[0]->Checkin }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Checkout Time</label>
        <input type="time" name="Checkout" class="form-control" value="{{ $RecordInfo[0]->Checkout }}">
      </div>
      <div class="mb-3">
        <label class="form-label">Record Status</label>
        <input type="text" name="RecordStatus" class="form-control" value="{{ $RecordInfo[0]->RecordStatus }}" required>
      </div>
      <div class="mt-2">
        <a href="{{ url('/viewDiscrepancy') }}" class="btn btn-secondary">Back</a>
      </div>
    </form>
  </div>
</div>
@endsection
