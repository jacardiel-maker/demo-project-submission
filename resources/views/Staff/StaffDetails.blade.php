@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Staff Details of Staff ID {{ $StaffInfo[0]->StaffID }}</h2>

<div class="card">
  <div class="card-body">
    <form action="" method="post">
      @csrf
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="Name" class="form-control" value="{{ $StaffInfo[0]->Name }}" required>
      </div>

      <div class="mt-2">

        @if($returnTo == 'settings')
          <a href="{{ url('/viewSetting') }}" class="btn btn-secondary">Back</a>

        @elseif($returnTo == 'accounts')
          <a href="{{ url('/viewAccount') }}" class="btn btn-secondary">Back</a>

        @elseif($returnTo == 'discrepancy')
          <a href="{{ url('/viewDiscrepancy') }}" class="btn btn-secondary">Back</a>

        @elseif($returnTo == 'visitorlog')
          <a href="{{ url('/viewLog') }}" class="btn btn-secondary">Back</a>

        @else
          <a href="{{ url('/viewStaff') }}" class="btn btn-secondary">Back</a>
        @endif

      </div>

    </form>
  </div>
</div>
@endsection
