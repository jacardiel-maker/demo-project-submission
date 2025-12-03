@extends('layouts.dashboard')

@section('content')
<h2 class="fw-bold mb-4">Fill Up Visitor Record</h2>

@if(session('Role') == 'Security')
    <div class="alert alert-danger">
        You are not allowed to add visitors.
    </div>
@else

<div class="accordion" id="visitorAccordion">

  {{-- Add Visitor --}}
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingVisitor">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseVisitor" aria-expanded="true">
        👤 Add Visitor
      </button>
    </h2>
    <div id="collapseVisitor" class="accordion-collapse collapse show" data-bs-parent="#visitorAccordion">
      <div class="accordion-body">
        <form action="{{ url('/create') }}" method="post">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Visitor ID</label>
              <input type="text" name="VisitorID" class="form-control" placeholder="Enter Visitor ID">
            </div>
            <div class="col-md-6">
              <label class="form-label">Name</label>
              <input type="text" name="Name" class="form-control" placeholder="Enter Name">
            </div>
            <div class="col-md-6">
              <label class="form-label">Contact Details</label>
              <input type="text" name="ContactDetails" class="form-control" placeholder="Enter Contact Details">
            </div>
            <div class="col-md-6">
              <label class="form-label">Purpose Of Visit</label>
              <input type="text" name="PurposeOfVisit" class="form-control" placeholder="Enter Purpose">
            </div>
          </div>
          <div class="mt-3 d-flex justify-content-between">
            <button class="btn btn-primary">Confirm</button>
            <a href="{{ url('/view') }}" class="btn btn-outline-secondary">View Visitors</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Add Person Being Visited --}}
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingPerson">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePerson">
        🏢 Add Person Being Visited
      </button>
    </h2>
    <div id="collapsePerson" class="accordion-collapse collapse" data-bs-parent="#visitorAccordion">
      <div class="accordion-body">
        <form action="{{ url('/createPerson') }}" method="post">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Person ID</label>
              <input type="text" name="PersonID" class="form-control" placeholder="Enter Person ID">
            </div>
            <div class="col-md-6">
              <label class="form-label">Name</label>
              <input type="text" name="Name" class="form-control" placeholder="Enter Name">
            </div>
            <div class="col-md-6">
              <label class="form-label">Department</label>
              <input type="text" name="Department" class="form-control" placeholder="Enter Department">
            </div>
          </div>
          <div class="mt-3 d-flex justify-content-between">
            <button class="btn btn-primary">Confirm</button>
            <a href="{{ url('/viewPerson') }}" class="btn btn-outline-secondary">View Person</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Add Visitor Record --}}
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingRecord">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRecord">
        📝 Add Visitor Record
      </button>
    </h2>
    <div id="collapseRecord" class="accordion-collapse collapse" data-bs-parent="#visitorAccordion">
      <div class="accordion-body">
        <form action="{{ url('/createRecord') }}" method="post">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Record ID</label>
              <input type="text" name="RecordID" class="form-control" placeholder="Enter Record ID">
            </div>
            <div class="col-md-6">
              <label class="form-label">Visitor ID</label>
              <input type="text" name="VisitorID" class="form-control" placeholder="Enter Visitor ID">
            </div>
            <div class="col-md-6">
              <label class="form-label">Person Being Visited</label>
              <input type="text" name="PersonBeingVisited" class="form-control" placeholder="Enter Person ID">
            </div>
            <div class="col-md-6">
              <label class="form-label">Check-in Time</label>
              <input type="time" name="Checkin" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Checkout Time (optional)</label>
              <input type="time" name="Checkout" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Record Status</label>
              <input type="text" name="RecordStatus" class="form-control" placeholder="Enter Status">
            </div>
          </div>
          <div class="mt-3 d-flex justify-content-between">
            <button class="btn btn-primary">Confirm</button>
            <a href="{{ url('/viewRecord') }}" class="btn btn-outline-secondary">View Records</a>
          </div>
        </form>
      </div>
    </div>
  </div>

</div>

@endif

{{-- Add Bootstrap JS so accordion works --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection
