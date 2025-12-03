<?php

namespace App\Http\Controllers;

use App\Models\SettingsModel;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    private function adminOnly() {
        if (session('Role') != 'Admin') abort(403);
    }

    public function viewSetting() {
        $this->adminOnly();

        $Setting = new SettingsModel();
        $dbResults = $Setting->SettingDetails();

        return view('System_Settings/ViewSetting', ['Setting' => $dbResults]);
    }

    public function addSetting() {
        $this->adminOnly();
        return view('System_Settings/AddSetting');
    }

    public function createSetting(Request $request) {
        $this->adminOnly();

        $SettingID = $request->input('SettingID');
        $UpdatedBy = $request->input('UpdatedBy');
        $DateUpdated = $request->input('DateUpdated');
        $Visitor_Fields = $request->input('Visitor_Fields');
        $Logging_Rules= $request->input('Logging_Rules');

        $model = new SettingsModel();
        $model->CreateSettingDetails($SettingID, $UpdatedBy, $DateUpdated, $Visitor_Fields, $Logging_Rules);

        return redirect('/viewSetting');
    }

    public function editSetting($SettingID) {
        $this->adminOnly();

        $Staff = new SettingsModel();
        $results = $Staff->EditSettingDetails($SettingID);

        return view('System_Settings/EditSetting', ['SettingInfo' => $results]);
    }

    public function updateSetting($SettingID, Request $request) {
        $this->adminOnly();

        $UpdatedBy = $request->input('UpdatedBy');
        $DateUpdated = $request->input('DateUpdated');
        $Visitor_Fields = $request->input('Visitor_Fields');
        $Logging_Rules = $request->input('Logging_Rules');

        $model = new SettingsModel();
        $model->UpdateSettingDetails($UpdatedBy, $DateUpdated, $Visitor_Fields, $Logging_Rules, $SettingID);

        return redirect('/viewSetting');
    }

    public function deleteSetting($SettingID) {
        $this->adminOnly();

        $Setting = new SettingsModel();
        $results = $Setting->EditSettingDetails($SettingID);

        return view('System_Settings/DeleteSetting', ['SettingInfo' => $results]);
    }

    public function destroySetting($SettingID) {
        $this->adminOnly();

        $model = new SettingsModel();
        $model->DeleteSettingDetails($SettingID);

        return redirect('/viewSetting');
    }
}
