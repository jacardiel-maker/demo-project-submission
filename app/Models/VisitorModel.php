<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class VisitorModel extends Model
{
    public function VisitorDetails() {
        return DB::select('Select * From visitors');
    }

    public function CreateVisitorDetails($VisitorID, $Name, $ContactDetails, $PurposeOfVisit) {
        return DB::insert('Insert Into visitors (VisitorID, Name, ContactDetails, PurposeOfVisit) Values (?, ?, ?, ?)', [$VisitorID, $Name, $ContactDetails, $PurposeOfVisit]);
    }

    public function EditVisitorDetails($VisitorID) {
        return DB::select('Select * From visitors Where VisitorID = ?', [$VisitorID]);
    }

    public function UpdateVisitorDetails($Name, $ContactDetails, $PurposeOfVisit, $VisitorID) {
        return DB::update('Update visitors Set Name = ?, ContactDetails = ?, PurposeOfVisit = ? Where VisitorID = ?', [$Name, $ContactDetails, $PurposeOfVisit, $VisitorID]);
    }

    public function DeleteVisitorDetails($VisitorID) {
        return DB::delete('Delete From visitors Where VisitorID = ?', [$VisitorID]);
    }

}
