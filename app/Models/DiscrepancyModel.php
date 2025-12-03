<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DiscrepancyModel extends Model
{
    public function DiscrepancyDetails() {
        return DB::select('Select * From flag_discrepancy');
    }

    public function CreateDiscrepancyDetails($DiscrepancyID, $RecordID, $StaffID, $Description, $Date_Flagged, $DiscrepancyStatus) {
        return DB::insert('Insert Into flag_discrepancy (DiscrepancyID, RecordID, StaffID, Description, Date_Flagged, DiscrepancyStatus) Values (?, ?, ?, ?, ?, ?)', [$DiscrepancyID, $RecordID, $StaffID, $Description, $Date_Flagged, $DiscrepancyStatus]);
    }

    public function EditDiscrepancyDetails($DiscrepancyID) {
        return DB::select('Select * From flag_discrepancy Where DiscrepancyID = ?', [$DiscrepancyID]);
    }

    public function UpdateDiscrepancyDetails($Description, $Date_Flagged, $DiscrepancyStatus, $DiscrepancyID) {
        return DB::update('Update flag_discrepancy Set Description = ?, Date_Flagged = ?, DiscrepancyStatus = ? Where DiscrepancyID = ?', [$Description, $Date_Flagged, $DiscrepancyStatus, $DiscrepancyID]);
    }

    public function DeleteDiscrepancyDetails($DiscrepancyID) {
        return DB::delete('Delete From flag_discrepancy Where DiscrepancyID = ?', [$DiscrepancyID]);
    }
}
