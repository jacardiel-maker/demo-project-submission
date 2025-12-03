<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class VisitorRecordModel extends Model
{
    public function VisitorRecordDetails() {
        return DB::select('Select * From visitor_record');
    }

    public function CreateVisitorRecordDetails($RecordID, $VisitorID, $PersonBeingVisited, $Checkin, $Checkout, $RecordStatus) {
        return DB::insert('Insert Into visitor_record (RecordID, VisitorID, PersonBeingVisited, Checkin, Checkout, RecordStatus) Values (?, ?, ?, ?, ?, ?)', [$RecordID, $VisitorID, $PersonBeingVisited, $Checkin, $Checkout, $RecordStatus]);
    }

    public function EditVisitorRecordDetails($RecordID) {
        return DB::select('Select * From visitor_record Where RecordID = ?', [$RecordID]);
    }

    public function UpdateVisitorRecordDetails($Checkin, $Checkout, $RecordStatus, $RecordID) {
        return DB::update('Update visitor_record Set Checkin = ?, Checkout = ?, RecordStatus = ? Where RecordID = ?', [$Checkin, $Checkout, $RecordStatus, $RecordID]);
    }

    public function DeleteVisitorRecordDetails($RecordID) {
        return DB::delete('Delete From visitor_record Where RecordID = ?', [$RecordID]);
    }

}
