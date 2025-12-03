@extends('layouts.dashboard')

@section('content')

{{-- ========================== --}}
{{-- ADMIN ONLY VALIDATION --}}
{{-- ========================== --}}
@if(session('Role') != 'Admin')
    <div class="alert alert-danger">Admins only.</div>
@else

<h2 class="fw-bold mb-3">Account List</h2>

<a href="{{ url('/addAccount') }}" class="btn btn-primary mb-3">Add Account</a>

@if (empty($Account))
    <div class="alert alert-warning">There is no data available.</div>
@else
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>AccountID</th>
                        <th>StaffID</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($Account as $a)
                    <tr>
                        <td>{{ $a->AccountID }}</td>
                        <td><a href="{{ url($a->StaffID.'/detailsStaff') }}?from=accounts">{{ $a->StaffID }}</a></td>
                        <td>{{ $a->Username }}</td>
                        <td>{{ $a->Password }}</td>
                        <td>{{ $a->Role }}</td>
                        <td>
                            <a href="{{ url($a->AccountID.'/editAccount') }}" class="btn btn-sm btn-warning">Edit</a>
                            <a href="{{ url($a->AccountID.'/deleteAccount') }}" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

@endif {{-- END ADMIN CHECK --}}

@endsection
