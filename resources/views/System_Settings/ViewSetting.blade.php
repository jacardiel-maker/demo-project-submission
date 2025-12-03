@extends('layouts.dashboard')
@if(session('Role') != 'Admin')
    <div class="alert alert-danger">Admins only.</div>
    @php return; @endphp
@endif

@section('content')
<h2 class="fw-bold mb-3">System Settings</h2>

<a href="{{ url('/addSetting') }}" class="btn btn-primary mb-3">Add Setting</a>

@if (empty($Setting))
  <div class="alert alert-warning">There is no data available.</div>
@else
  <div class="card">
    <div class="card-body">
      <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
          <tr>
            <th>SettingID</th>
            <th>UpdatedBy</th>
            <th>DateUpdated</th>
            <th>Visitor Fields</th>
            <th>Logging Rules</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($Setting as $s)
            <tr>
              <td>{{ $s->SettingID }}</td>
             <td><a href="{{ url($s->UpdatedBy.'/detailsStaff') }}?from=settings">{{ $s->UpdatedBy }}</a></td>
              <td>{{ $s->DateUpdated }}</td>
              <td>{{ $s->Visitor_Fields }}</td>
              <td>{{ $s->Logging_Rules }}</td>
              <td>
                <a href="{{ url($s->SettingID.'/editSetting') }}" class="btn btn-sm btn-warning">Edit</a>
                <a href="{{ url($s->SettingID.'/deleteSetting') }}" class="btn btn-sm btn-danger">Delete</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endif
@endsection
