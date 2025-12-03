@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Visitor Records</h2>

{{-- Hide Add Record button for Security --}}
@if(session('Role') != 'Security')
    <a href="{{ url('/addRecord') }}" class="btn btn-primary mb-3">Add Record</a>
@endif

@if (empty($Record))
  <div class="alert alert-warning">There is no data available.</div>
@else
  <div class="card">
    <div class="card-body">
      <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
          <tr>
            <th>RecordID</th>
            <th>VisitorID</th>
            <th>PersonBeingVisited</th>
            <th>Checkin</th>
            <th>Checkout</th>
            <th>RecordStatus</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($Record as $r)
          <tr>
            <td>{{ $r->RecordID }}</td>

            <td>
              <a href="{{ url($r->VisitorID.'/details') }}">
                {{ $r->VisitorID }}
              </a>
            </td>

            <td>
              <a href="{{ url($r->PersonBeingVisited.'/detailsPerson') }}">
                {{ $r->PersonBeingVisited }}
              </a>
            </td>

            <td>{{ $r->Checkin }}</td>
            <td>{{ $r->Checkout }}</td>
            <td>{{ $r->RecordStatus }}</td>

            <td>
              @if(session('Role') != 'Security')
                <a href="{{ url($r->RecordID.'/editRecord') }}" class="btn btn-sm btn-warning">Edit</a>
                <a href="{{ url($r->RecordID.'/deleteRecord') }}" class="btn btn-sm btn-danger">Delete</a>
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
