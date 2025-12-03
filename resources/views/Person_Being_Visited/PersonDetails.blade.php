@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Person Being Visited Details of Person ID {{ $PersonInfo[0]->PersonID }}</h2>

<div class="card">
  <div class="card-body">
    <form action="" method="post">
      @csrf
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="Name" class="form-control" value="{{ $PersonInfo[0]->Name }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Department</label>
        <input type="text" name="Department" class="form-control" value="{{ $PersonInfo[0]->Department }}" required>
      </div>
      <div class="mt-2">
        <a href="{{ url('/viewRecord') }}" class="btn btn-secondary">Back</a>
      </div>
    </form>
  </div>
</div>
@endsection
