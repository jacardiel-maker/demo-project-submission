@extends('layouts.dashboard')

@section('content')

<div class="card p-4">
    <h3>Edit Account Role</h3>

    <form action="{{ url('/updateRole/' . $AccountInfo->AccountID) }}" method="post">
        @csrf

        <input type="hidden" name="StaffID" value="{{ $AccountInfo->StaffID }}">

        <div class="mb-3">
            <label>Username</label>
            <input type="text" class="form-control" value="{{ $AccountInfo->Username }}" readonly>
        </div>

        <div class="mb-3">
            <label>Select New Role</label>
            <select name="Role" class="form-select" required>
                <option value="Admin" {{ $AccountInfo->Role == 'Admin' ? 'selected' : '' }}>Admin</option>
                <option value="Reception" {{ $AccountInfo->Role == 'Reception' ? 'selected' : '' }}>Reception</option>
                <option value="Security" {{ $AccountInfo->Role == 'Security' ? 'selected' : '' }}>Security</option>
            </select>
        </div>

        <button class="btn btn-primary">Save Changes</button>
        <a href="/viewAccount" class="btn btn-secondary">Cancel</a>
    </form>
</div>

@endsection
