<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LogModel extends Model
{
    protected $table = 'visitor_log';
    public $timestamps = false;

    // Returns query builder for filtering
    public function LogDetailsQuery() {
        return DB::table($this->table);
    }

    // Get all logs (collection)
    public function LogDetails() {
        return DB::table($this->table)->get();
    }

    // Create new log
    public function CreateLogDetails($VisitorLogID, $RecordID, $StaffID, $VisitDate, $LogDate) {
        return DB::table($this->table)->insert([
            'VisitorLogID' => $VisitorLogID,
            'RecordID' => $RecordID,
            'StaffID' => $StaffID,
            'VisitDate' => $VisitDate,
            'LogDate' => $LogDate,
        ]);
    }

    // Get single log info
    public function EditLogDetails($VisitorLogID) {
        return DB::table('visitor_log')
                ->where('VisitorLogID', $VisitorLogID)
                ->first(); // returns a single object, not array
    }

    // Update log
    public function UpdateLogDetails($VisitDate, $LogDate, $VisitorLogID) {
        return DB::table($this->table)
            ->where('VisitorLogID', $VisitorLogID)
            ->update([
                'VisitDate' => $VisitDate,
                'LogDate' => $LogDate,
            ]);
    }

    // Delete log
    public function DeleteLogDetails($VisitorLogID) {
        return DB::table($this->table)
            ->where('VisitorLogID', $VisitorLogID)
            ->delete();
    }
}
