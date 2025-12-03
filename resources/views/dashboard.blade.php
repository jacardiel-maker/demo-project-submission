@extends('layouts.dashboard')

@section('content')
<h1 class="fw-bold mb-4">Dashboard</h1>

<div class="row">

    <div class="col-md-3">
        <div class="card shadow text-center p-3">
            <h4>Total Visitors</h4>
            <h1>{{ $visitors }}</h1>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow text-center p-3">
            <h4>Total Staff</h4>
            <h1>{{ $staff }}</h1>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow text-center p-3">
            <h4>Active Records</h4>
            <h1>{{ $records }}</h1>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow text-center p-3">
            <h4>Discrepancies</h4>
            <h1>{{ $flags }}</h1>
        </div>
    </div>

</div>

{{-- Live Clock at the Bottom --}}
<div class="row mt-5">
    <div class="col-12">
        <div class="card shadow text-center p-5" style="background-color: #343a40; color: #fff; border-radius: 15px;">
            <h3 class="mb-3">Current Time</h3>
            <h1 id="currentTime" style="font-size: 4rem; font-weight: bold;"></h1>
        </div>
    </div>
</div>

{{-- JavaScript for live clock --}}
<script>
    function updateTime() {
        const now = new Date();
        const options = { 
            weekday: 'long', year: 'numeric', month: 'long', 
            day: 'numeric', hour: 'numeric', minute: 'numeric', second: 'numeric',
            hour12: true 
        };
        document.getElementById('currentTime').textContent = now.toLocaleString('en-US', options);
    }

    // Update immediately
    updateTime();
    // Update every second
    setInterval(updateTime, 1000);
</script>
@endsection
