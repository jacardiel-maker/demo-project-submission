<?php

namespace App\Http\Controllers;

use App\Models\StaffModel;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function viewStaff() {
    $Staff = new StaffModel();

    $dbResults = $Staff->StaffDetails();
    $data = [
      'Staff' => $dbResults,
    ];
    return view('Staff/ViewStaff', $data);
  }

  public function addStaff() {
    return view('Staff/AddStaff');
  }

  public function createStaff(Request $request) {
    $StaffID = $request->input('StaffID');
    $Name = $request->input('Name');
    $Role = $request->input('Role');

    $model = new StaffModel();
    $model->CreateStaffDetails($StaffID, $Name, $Role);

    return redirect('/addStaff');
  }

  public function detailsStaff($StaffID, Request $request) {
    $Staff = new StaffModel();
    $results = $Staff->EditStaffDetails($StaffID);

    // get the source page
    $returnTo = $request->query('from', 'accounts');

    $data = [
        'StaffInfo' => $results,
        'returnTo' => $returnTo
    ];

    return view('Staff/StaffDetails', $data);
}

  public function editStaff($StaffID) {
    $Staff = new StaffModel();
    $results = $Staff->EditStaffDetails($StaffID);

    $data = [
      'StaffInfo' => $results,
    ];
    return view('Staff/EditStaff', $data);
  }

  public function updateStaff($StaffID, Request $request) {
    $Name = $request->input('Name');
    $Role = $request->input('Role');

    $model = new StaffModel();
    $model->UpdateStaffDetails($Name, $Role, $StaffID);
    return redirect('/viewStaff');
  }

  public function deleteStaff($StaffID) {
    $Visitor = new StaffModel();
    $results = $Visitor->EditStaffDetails($StaffID);

    $data = [
      'StaffInfo' => $results,
    ];
    return view('Staff/DeleteStaff', $data);
  }

  public function destroyStaff($StaffID) {
    $model = new StaffModel();
    $model->DeleteStaffDetails($StaffID);
    return redirect('/viewStaff');
  }
}
