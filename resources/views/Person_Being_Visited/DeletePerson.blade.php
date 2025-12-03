@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Delete Person</h2>

<div class="card">
  <div class="card-body text-center">
    <p class="fs-5">Are you sure you want to delete <strong>Person ID {{ $PersonInfo[0]->PersonID }}</strong>?</p>
    <div class="d-flex justify-content-center gap-3 mt-3">
      <a href="{{ url($PersonInfo[0]->PersonID.'/destroyPerson') }}" class="btn btn-danger">Yes</a>
      <a href="{{ url('/viewPerson') }}" class="btn btn-secondary">No</a>
    </div>
  </div>
</div>
@endsection
