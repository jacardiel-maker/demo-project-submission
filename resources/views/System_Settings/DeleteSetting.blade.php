@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Delete System Setting</h2>

<div class="card">
  <div class="card-body text-center">
    <p class="fs-5">Are you sure you want to delete <strong>Setting ID {{ $SettingInfo[0]->SettingID }}</strong>?</p>
    <div class="d-flex justify-content-center gap-3 mt-3">
      <a href="{{ url($SettingInfo[0]->SettingID.'/destroySetting') }}" class="btn btn-danger">Yes</a>
      <a href="{{ url('/viewSetting') }}" class="btn btn-secondary">No</a>
    </div>
  </div>
</div>
@endsection
