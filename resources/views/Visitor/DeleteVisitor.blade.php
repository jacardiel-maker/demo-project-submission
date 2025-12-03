@extends('layouts.dashboard')

@section('content')

{{-- ============================== --}}
{{-- SECURITY ROLE VALIDATION --}}
{{-- ============================== --}}
@if(session('Role') == 'Security')
    <div class="alert alert-danger">You are not allowed to delete visitor records.</div>
@else

<h2 class="fw-bold mb-3">Delete Visitor</h2>

<div class="card">
  <div class="card-body text-center">
    
    @if(!empty($VisitorInfo))
      <p class="fs-5">
        Are you sure you want to delete 
        <strong>Visitor ID {{ $VisitorInfo[0]->VisitorID }}</strong>?
      </p>

      <div class="d-flex justify-content-center gap-3 mt-3">
        <a href="{{ url($VisitorInfo[0]->VisitorID.'/destroy') }}" class="btn btn-danger">Yes</a>
        <a href="{{ url('/view') }}" class="btn btn-secondary">No</a>
      </div>
    @else
      <div class="alert alert-warning">Visitor record not found.</div>
    @endif

  </div>
</div>

@endif {{-- END SECURITY CHECK --}}

@endsection
