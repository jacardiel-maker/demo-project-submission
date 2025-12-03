<?php

namespace App\Http\Controllers;

use App\Models\DiscrepancyModel;
use Illuminate\Http\Request;

class DiscrepancyController extends Controller
{
    public function viewDiscrepancy() {

        // ALL roles can view discrepancy records
        if (!session('logged_in')) return redirect('/login');

        $Account= new DiscrepancyModel();
        $dbResults = $Account->DiscrepancyDetails();

        return view('Flag_Discrepancy/ViewDiscrepancy', ['Discrepancy' => $dbResults]);
    }

    public function addDiscrepancy() {

        // Security and Admin can flag discrepancy
        if (session('Role') == 'Reception') return abort(403);

        return view('Flag_Discrepancy/AddDiscrepancy');
    }

    public function createDiscrepancy(Request $request) {

        if (session('Role') == 'Reception') return abort(403);

        $DiscrepancyID = $request->input('DiscrepancyID');
        $RecordID = $request->input('RecordID');
        $StaffID = $request->input('StaffID');
        $Description = $request->input('Description');
        $Date_Flagged = $request->input('Date_Flagged');
        $DiscrepancyStatus = $request->input('DiscrepancyStatus');

        $model = new DiscrepancyModel();
        $model->CreateDiscrepancyDetails($DiscrepancyID, $RecordID, $StaffID, $Description, $Date_Flagged, $DiscrepancyStatus);

        return redirect('/viewDiscrepancy');
    }

    public function editDiscrepancy($DiscrepancyID) {

        // ONLY ADMIN CAN EDIT
        if (session('Role') != 'Admin') return abort(403);

        $Discrepancy = new DiscrepancyModel();
        $results = $Discrepancy->EditDiscrepancyDetails($DiscrepancyID);

        return view('Flag_Discrepancy/EditDiscrepancy', ['DiscrepancyInfo' => $results]);
    }

    public function updateDiscrepancy($DiscrepancyID, Request $request) {

        if (session('Role') != 'Admin') return abort(403);

        $Description = $request->input('Description');
        $Date_Flagged = $request->input('Date_Flagged');
        $DiscrepancyStatus = $request->input('DiscrepancyStatus');

        $model = new DiscrepancyModel();
        $model->UpdateDiscrepancyDetails($Description, $Date_Flagged, $DiscrepancyStatus, $DiscrepancyID);

        return redirect('/viewDiscrepancy');
    }

    public function deleteDiscrepancy($DiscrepancyID) {

        if (session('Role') != 'Admin') return abort(403);

        $Account = new DiscrepancyModel();
        $results = $Account->EditDiscrepancyDetails($DiscrepancyID);

        return view('Flag_Discrepancy/DeleteDiscrepancy', ['DiscrepancyInfo' => $results]);
    }

    public function destroyDiscrepancy($DiscrepancyID) {

        if (session('Role') != 'Admin') return abort(403);

        $model = new DiscrepancyModel();
        $model->DeleteDiscrepancyDetails($DiscrepancyID);

        return redirect('/viewDiscrepancy');
    }
}
