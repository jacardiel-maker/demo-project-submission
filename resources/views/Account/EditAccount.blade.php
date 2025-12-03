@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Edit Account</h2>

<div class="card">
  <div class="card-body">
    <form action="{{ url($AccountInfo[0]->AccountID.'/updateAccount') }}" method="post">
      @csrf
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="Username" class="form-control" value="{{ $AccountInfo[0]->Username }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="text" name="Password" class="form-control" value="{{ $AccountInfo[0]->Password }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Role</label>
        <select name="Role" class="form-control" required>
          <option value="Admin" {{ $AccountInfo[0]->Role == 'Admin' ? 'selected' : '' }}>Admin</option>
          <option value="Reception" {{ $AccountInfo[0]->Role == 'Reception' ? 'selected' : '' }}>Reception</option>
          <option value="Security" {{ $AccountInfo[0]->Role == 'Security' ? 'selected' : '' }}>Security</option>
        </select>
      </div>
      <div class="d-grid">
        <button class="btn btn-success">Confirm</button>
      </div>
      <div class="mt-2">
        <a href="{{ url('/viewAccount') }}" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
