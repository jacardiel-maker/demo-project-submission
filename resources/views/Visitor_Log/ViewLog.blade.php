@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Visitor Logs</h2>

{{-- Only allow roles other than Reception and Security to add logs --}}
@if(session('Role') != 'Reception' && session('Role') != 'Security')
    <a href="{{ url('/addLog') }}" class="btn btn-primary mb-3">Add Log</a>
@endif

{{-- Search / Filter Form --}}
<form action="{{ url('/viewLog') }}" method="GET" class="row g-3 mb-3">
  <div class="col-md-3">
    <p>Start Date</p>
    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
  </div>
  <div class="col-md-3">
    <p>End Date</p>
    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
  </div>
  <div class="col-md-2">
    <button type="submit" class="btn btn-secondary">Filter</button>
  </div>
  <div class="col-md-2">
    <a href="{{ url('/viewLog') }}" class="btn btn-outline-secondary">Today</a>
  </div>
</form>

@if (empty($Log))
  <div class="alert alert-warning">There is no data available.</div>
@else
  <div class="card">
    <div class="card-body">
      <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
          <tr>
            <th>VisitorLogID</th>
            <th>RecordID</th>
            <th>StaffID</th>
            <th>VisitDate</th>
            <th>LogDate</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($Log as $l)
            <tr>
              <td>{{ $l->VisitorLogID }}</td>
              <td>{{ $l->RecordID }}</td>

              <td>
                <a href="{{ url($l->StaffID.'/detailsStaff') }}?from=visitorlog">
                    {{ $l->StaffID }}
                </a>
              </td>

              <td>{{ $l->VisitDate }}</td>
              <td>{{ $l->LogDate }}</td>

              <td>
                @if(session('Role') != 'Security' && session('Role') != 'Reception')
                    <a href="{{ url($l->VisitorLogID.'/editLog') }}" class="btn btn-sm btn-warning">Edit</a>
                    <a href="{{ url($l->VisitorLogID.'/deleteLog') }}" class="btn btn-sm btn-danger">Delete</a>
                @else
                    <span class="text-muted">No actions available</span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endif
@endsection
