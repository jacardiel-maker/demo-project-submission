@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-3">Visitor List</h2>

<a href="{{ url('/add') }}" class="btn btn-primary mb-3">Add Visitor</a>

@if (empty($Visitor))
  <div class="alert alert-warning">There is no data available.</div>
@else
  <div class="card">
    <div class="card-body">
      <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
          <tr>
            <th>VisitorID</th>
            <th>Name</th>
            <th>ContactDetails</th>
            <th>PurposeOfVisit</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($Visitor as $v)
            <tr>
              <td>{{ $v->VisitorID }}</td>
              <td>{{ $v->Name }}</td>
              <td>{{ $v->ContactDetails }}</td>
              <td>{{ $v->PurposeOfVisit }}</td>
              <td>
                {{-- Edit & Delete: Only Admin or Reception --}}
                @if(session('Role') == 'Admin' || session('Role') == 'Reception')
                    <a href="{{ url($v->VisitorID.'/edit') }}" class="btn btn-sm btn-primary">Edit</a>
                    <a href="{{ url($v->VisitorID.'/delete') }}" class="btn btn-sm btn-danger">Delete</a>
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
