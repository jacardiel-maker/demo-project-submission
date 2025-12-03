@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Discrepancy List</h2>

<a href="{{ url('/addDiscrepancy') }}" class="btn btn-primary mb-3">Add Discrepancy</a>

@if (empty($Discrepancy))
  <div class="alert alert-warning">There is no data available.</div>
@else
  <div class="card">
    <div class="card-body">
      <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
          <tr>
            <th>DiscrepancyID</th>
            <th>RecordID</th>
            <th>StaffID</th>
            <th>Description</th>
            <th>Date Flagged</th>
            <th>Discrepancy Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($Discrepancy as $d)
            <tr>
              <td>{{ $d->DiscrepancyID }}</td>
              <td><a href="{{ url($d->RecordID.'/detailsRecord') }}">{{ $d->RecordID }}</a></td>
              <td><a href="{{ url($d->StaffID.'/detailsStaff') }}?from=discrepancy">{{ $d->StaffID }}</a></td>
              <td>{{ $d->Description }}</td>
              <td>{{ $d->Date_Flagged }}</td>
              <td>{{ $d->DiscrepancyStatus }}</td>
              <td>
                  {{-- Only Admin can Edit/Update/Delete discrepancies --}}
                  @if(session('Role') == 'Admin')
                      <a href="{{ $d->DiscrepancyID.'/editDiscrepancy' }}" class="btn btn-sm btn-primary">Edit</a>
                      <a href="{{ $d->DiscrepancyID.'/deleteDiscrepancy' }}" class="btn btn-sm btn-danger">Delete</a>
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
