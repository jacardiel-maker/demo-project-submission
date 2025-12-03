@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Person Being Visited List</h2>

<a href="{{ url('/addPerson') }}" class="btn btn-primary mb-3">Add Person Being Visited</a>

@if (empty($Person))
  <div class="alert alert-warning">There is no data available.</div>
@else
  <div class="card">
    <div class="card-body">
      <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
          <tr>
            <th>PersonID</th>
            <th>Name</th>
            <th>Department</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($Person as $p)
            <tr>
              <td>{{ $p->PersonID }}</td>
              <td>{{ $p->Name }}</td>
              <td>{{ $p->Department }}</td>
              <td>
                @if(session('Role') != 'Security' && session('Role') != 'Reception')
                    <a href="{{ url($p->PersonID.'/editPerson') }}" class="btn btn-sm btn-warning">Edit</a>
                    <a href="{{ url($p->PersonID.'/deletePerson') }}" class="btn btn-sm btn-danger">Delete</a>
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
