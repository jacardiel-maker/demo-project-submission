@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Edit System Setting</h2>

<div class="card">
  <div class="card-body">
    <form action="{{ url($SettingInfo[0]->SettingID.'/updateSetting') }}" method="post">
      @csrf
      <div class="mb-3">
        <label class="form-label">Updated By (StaffID)</label>
        <input type="text" name="UpdatedBy" class="form-control" value="{{ $SettingInfo[0]->UpdatedBy }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Date Updated</label>
        <input type="date" name="DateUpdated" class="form-control" value="{{ $SettingInfo[0]->DateUpdated }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Visitor Fields</label>
        <input type="text" name="Visitor_Fields" class="form-control" value="{{ $SettingInfo[0]->Visitor_Fields }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Logging Rules</label>
        <input type="text" name="Logging_Rules" class="form-control" value="{{ $SettingInfo[0]->Logging_Rules }}" required>
      </div>
      <div class="d-grid">
        <button class="btn btn-success">Confirm</button>
      </div>
      <div class="mt-2">
        <a href="{{ url('/viewSetting') }}" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
