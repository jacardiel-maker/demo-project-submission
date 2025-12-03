@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Staff List</h2>

<a href="{{ url('/addStaff') }}" class="btn btn-primary mb-3">Add Staff</a>

@if (empty($Staff))
  <div class="alert alert-warning">There is no data available.</div>
@else
  <div class="card">
    <div class="card-body">
      <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
          <tr>
            <th>StaffID</th>
            <th>Name</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($Staff as $s)
            <tr>
              <td>{{ $s->StaffID }}</td>
              <td>{{ $s->Name }}</td>
              <td>
                <a href="{{ url($s->StaffID.'/editStaff') }}" class="btn btn-sm btn-warning">Edit</a>
                <a href="{{ url($s->StaffID.'/deleteStaff') }}" class="btn btn-sm btn-danger">Delete</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endif
@endsection
