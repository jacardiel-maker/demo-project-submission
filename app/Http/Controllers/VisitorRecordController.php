<?php

namespace App\Http\Controllers;

use App\Models\VisitorRecordModel;
use Illuminate\Http\Request;

class VisitorRecordController extends Controller
{
    public function viewRecord() {
    $Visitor = new VisitorRecordModel();
    $dbResults = $Visitor->VisitorRecordDetails();

    $data = [
      'Record' => $dbResults,
    ];
    return view('Visitor_Record/ViewRecord', $data);
  }

  public function addRecord() {
    return view('Visitor_Record/AddRecord');
  }

  public function createRecord(Request $request) {
    $RecordID = $request->input('RecordID');
    $VisitorID = $request->input('VisitorID');
    $PersonBeingVisited = $request->input('PersonBeingVisited');
    $Checkin = $request->input('Checkin');
    $Checkout = $request->input('Checkout');
    $RecordStatus = $request->input('RecordStatus');

    $model = new VisitorRecordModel();
    $model->CreateVisitorRecordDetails($RecordID, $VisitorID, $PersonBeingVisited,$Checkin, $Checkout, $RecordStatus);

    return redirect('/add');
  }

  public function detailsRecord($RecordID) {
    $Record = new VisitorRecordModel();
    $results = $Record->EditVisitorRecordDetails($RecordID);

    $data = [
      'RecordInfo' => $results,
    ];
    return view('Visitor_Record/RecordDetails', $data);
  }

  public function editRecord($RecordID) {
    $Record = new VisitorRecordModel();
    $results = $Record->EditVisitorRecordDetails($RecordID);

    $data = [
      'RecordInfo' => $results,
    ];
    return view('Visitor_Record/EditRecord', $data);
  }

  public function updateRecord($RecordID, Request $request) {
    $Checkin = $request->input('Checkin');
    $Checkout = $request->input('Checkout');
    $RecordStatus = $request->input('RecordStatus');

    $model = new VisitorRecordModel();
    $model->UpdateVisitorRecordDetails($Checkin, $Checkout, $RecordStatus, $RecordID);
    return redirect('/viewRecord');
  }

  public function deleteRecord($RecordID) {
    $Record = new VisitorRecordModel();
    $results = $Record->EditVisitorRecordDetails($RecordID);

    $data = [
      'RecordInfo' => $results,
    ];
    return view('Visitor_Record/DeleteRecord', $data);
  }

  public function destroyRecord($RecordID) {
    $model = new VisitorRecordModel();
    $model->DeleteVisitorRecordDetails($RecordID);
    return redirect('/viewRecord');
  }
}
