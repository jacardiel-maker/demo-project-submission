@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Edit Staff</h2>

<div class="card">
  <div class="card-body">
    <form action="{{ url($StaffInfo[0]->StaffID.'/updateStaff') }}" method="post">
      @csrf
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="Name" class="form-control" value="{{ $StaffInfo[0]->Name }}" required>
      </div>
      <div class="d-grid">
        <button class="btn btn-success">Confirm</button>
      </div>
      <div class="mt-2">
        <a href="{{ url('/viewStaff') }}" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
