<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class StaffModel extends Model
{
    public function StaffDetails() {
        return DB::select('Select * From staff');
    }

    public function CreateStaffDetails($StaffID, $Name, $Role) {
        return DB::insert('Insert Into staff (StaffID, Name, Role) Values (?, ?, ?)', [$StaffID, $Name, $Role]);
    }

    public function EditStaffDetails($StaffID) {
        return DB::select('Select * From staff Where StaffID = ?', [$StaffID]);
    }

    public function UpdateStaffDetails($Name, $Role, $StaffID) {
        return DB::update('Update staff Set Name = ?, Role = ? Where StaffID = ?', [$Name, $Role, $StaffID]);
    }

    public function DeleteStaffDetails($StaffID) {
        return DB::delete('Delete From staff Where StaffID = ?', [$StaffID]);
    }
}
