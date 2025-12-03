<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SettingsModel extends Model
{
    public function SettingDetails() {
        return DB::select('Select * From system_settings');
    }

    public function CreateSettingDetails($SettingID, $UpdatedBy, $DateUpdated, $Visitor_Fields, $Logging_Rules) {
        return DB::insert('Insert Into system_settings (SettingID, UpdatedBy, DateUpdated, Visitor_Fields, Logging_Rules) Values (?, ?, ?, ?, ?)', [$SettingID, $UpdatedBy, $DateUpdated, $Visitor_Fields, $Logging_Rules]);
    }

    public function EditSettingDetails($SettingID) {
        return DB::select('Select * From system_settings Where SettingID = ?', [$SettingID]);
    }

    public function UpdateSettingDetails($UpdatedBy, $DateUpdated, $Visitor_Fields, $Logging_Rules, $StaffID) {
        return DB::update('Update system_settings Set UpdatedBy = ?, DateUpdated = ?, Visitor_Fields = ?, Logging_Rules = ? Where SettingID = ?', [$UpdatedBy, $DateUpdated, $Visitor_Fields, $Logging_Rules, $StaffID]);
    }

    public function DeleteSettingDetails($SettingID) {
        return DB::delete('Delete From system_settings Where SettingID = ?', [$SettingID]);
    }
}
