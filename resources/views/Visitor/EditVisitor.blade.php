@extends('layouts.dashboard')

@section('content')

{{-- ============================== --}}
{{-- SECURITY ROLE VALIDATION --}}
{{-- ============================== --}}
@if(session('Role') == 'Security')
    <div class="alert alert-danger">You are not allowed to edit visitor records.</div>
@else

<h2 class="fw-bold mb-3">Edit Visitor</h2>

<div class="card">
  <div class="card-body">

    @if(!empty($VisitorInfo))
    <form action="{{ url($VisitorInfo[0]->VisitorID.'/update') }}" method="post">
      @csrf

      <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="Name" class="form-control" value="{{ $VisitorInfo[0]->Name }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Contact Details</label>
        <input type="text" name="ContactDetails" class="form-control" value="{{ $VisitorInfo[0]->ContactDetails }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Purpose Of Visit</label>
        <input type="text" name="PurposeOfVisit" class="form-control" value="{{ $VisitorInfo[0]->PurposeOfVisit }}" required>
      </div>

      <div class="d-grid">
        <button class="btn btn-success">Confirm</button>
      </div>

      <div class="mt-2">
        <a href="{{ url('/view') }}" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
    @else
      <div class="alert alert-warning">Visitor record not found.</div>
    @endif

  </div>
</div>

@endif {{-- END SECURITY CHECK --}}

@endsection
