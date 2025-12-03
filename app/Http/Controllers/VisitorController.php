<?php

namespace App\Http\Controllers;

use App\Models\VisitorModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitorController extends Controller
{
    public function viewVisitor() {

        // Reception, Security, Admin CAN view
        if (!session('logged_in')) return redirect('/login');

        $Visitor = new VisitorModel();
        $dbResults = $Visitor->VisitorDetails();

        return view('Visitor/ViewVisitor', ['Visitor' => $dbResults]);
    }

    public function addVisitor() {

        // ONLY Reception and Admin can add
        if (session('Role') == 'Security') return abort(403, 'Unauthorized');

        return view('Visitor/AddVisitor');
    }

    public function createVisitor(Request $request) {

        if (session('Role') == 'Security') return abort(403, 'Unauthorized');

        $VisitorID = $request->input('VisitorID');
        $Name = $request->input('Name');
        $ContactDetails = $request->input('ContactDetails');
        $PurposeOfVisit = $request->input('PurposeOfVisit');

        $model = new VisitorModel();
        $model->CreateVisitorDetails($VisitorID, $Name, $ContactDetails, $PurposeOfVisit);

        return redirect('/add');
    }

    public function details($VisitorID) {

        $Visitor = new VisitorModel();
        $results = $Visitor->EditVisitorDetails($VisitorID);

        return view('Visitor/VisitorDetails', ['VisitorInfo' => $results]);
    }

    public function editVisitor($VisitorID) {

        // ONLY Reception and Admin can edit
        if (session('Role') == 'Security') return abort(403);

        $Visitor = new VisitorModel();
        $results = $Visitor->EditVisitorDetails($VisitorID);

        return view('Visitor/EditVisitor', ['VisitorInfo' => $results]);
    }

    public function updateVisitor($VisitorID, Request $request) {

        if (session('Role') == 'Security') return abort(403);

        $Name = $request->input('Name');
        $ContactDetails = $request->input('ContactDetails');
        $PurposeOfVisit = $request->input('PurposeOfVisit');

        $model = new VisitorModel();
        $model->UpdateVisitorDetails($Name, $ContactDetails, $PurposeOfVisit, $VisitorID);
        return redirect('/view');
    }

    public function deleteVisitor($VisitorID) {

        // Security cannot delete
        if (session('Role') == 'Security') return abort(403);

        $Visitor = new VisitorModel();
        $results = $Visitor->EditVisitorDetails($VisitorID);

        return view('Visitor/DeleteVisitor', ['VisitorInfo' => $results]);
    }

    public function destroyVisitor($VisitorID) {

        // Security cannot delete
        if (session('Role') == 'Security') return abort(403);

        // Reception can delete ONLY if no logs exist
        if (session('Role') == 'Reception') {

            $logs = DB::table('visitor_logs')
                        ->where('VisitorID', $VisitorID)
                        ->count();

            if ($logs > 0) {
                return back()->with('error', 'Cannot delete: visitor has time logs.');
            }
        }

        $model = new VisitorModel();
        $model->DeleteVisitorDetails($VisitorID);

        return redirect('/view');
    }
}
