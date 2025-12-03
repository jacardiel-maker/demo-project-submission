<?php

namespace App\Http\Controllers;

use App\Models\LogModel;
use Illuminate\Http\Request;

class LogController extends Controller
{
    // View logs with optional date filter
    public function viewLog(Request $request) {
        $logModel = new LogModel();

        // Start with the query builder
        $query = $logModel->LogDetailsQuery();

        // Filter by dates if provided
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('LogDate', [$request->start_date, $request->end_date]);
        } else {
            // Default: current day
            $query->whereDate('LogDate', date('Y-m-d'));
        }

        $logs = $query->get();

        return view('Visitor_Log/ViewLog', ['Log' => $logs]);
    }

    // Show add log form
    public function addLog() {
        return view('Visitor_Log/AddLog');
    }

    // Create a new log
    public function createLog(Request $request) {
        $logModel = new LogModel();
        $logModel->CreateLogDetails(
            $request->input('VisitorLogID'),
            $request->input('RecordID'),
            $request->input('StaffID'),
            $request->input('VisitDate'),
            $request->input('LogDate')
        );

        return redirect('/viewLog');
    }

    // Show edit log form
    public function editLog($VisitorLogID) {
        $logModel = new LogModel();
        $logInfo = $logModel->EditLogDetails($VisitorLogID);

        return view('Visitor_Log/EditLog', ['LogInfo' => $logInfo]);
    }

    // Update log
    public function updateLog($VisitorLogID, Request $request) {
        $logModel = new LogModel();
        $logModel->UpdateLogDetails(
            $request->input('VisitDate'),
            $request->input('LogDate'),
            $VisitorLogID
        );

        return redirect('/viewLog');
    }

    // Show delete confirmation
    public function deleteLog($VisitorLogID) {
        $Log = new LogModel();
        $result = $Log->EditLogDetails($VisitorLogID); // single object

        return view('Visitor_Log/DeleteLog', ['LogInfo' => $result]);
    }


    // Destroy log
    public function destroyLog($VisitorLogID) {
        $logModel = new LogModel();
        $logModel->DeleteLogDetails($VisitorLogID);

        return redirect('/viewLog');
    }
}
