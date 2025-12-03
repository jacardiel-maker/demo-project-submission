<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\VisitorRecordController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\DiscrepancyController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;


Route::get('/', function () {
    return redirect('/login');
});

//Visitor Table

Route::get('/view', [VisitorController::class, 'viewVisitor']);

Route::get('/add', [VisitorController::class, 'addVisitor']);

Route::post('/create', [VisitorController::class, 'createVisitor']);

Route::get('{VisitorID}/details', [VisitorController::class, 'details']);

Route::get('{VisitorID}/edit', [VisitorController::class, 'editVisitor']);

Route::post('{VisitorID}/update', [VisitorController::class, 'updateVisitor']);

Route::get('{VisitorID}/delete', [VisitorController::class, 'deleteVisitor']);

Route::get('{VisitorID}/destroy', [VisitorController::class, 'destroyVisitor']);

//Person Being Visited Table

Route::get('/viewPerson', [PersonController::class, 'viewPerson']);

Route::get('/addPerson', [PersonController::class, 'addPerson']);

Route::post('/createPerson', [PersonController::class, 'createPerson']);

Route::get('{PersonID}/detailsPerson', [PersonController::class, 'detailsPerson']);

Route::get('{PersonID}/editPerson', [PersonController::class, 'editPerson']);

Route::post('{PersonID}/updatePerson', [PersonController::class, 'updatePerson']);

Route::get('{PersonID}/deletePerson', [PersonController::class, 'deletePerson']);

Route::get('{PersonID}/destroyPerson', [PersonController::class, 'destroyPerson']);

//Visitor Record Table

Route::get('/viewRecord', [VisitorRecordController::class, 'viewRecord']);

Route::get('/addRecord', [VisitorRecordController::class, 'addRecord']);

Route::post('/createRecord', [VisitorRecordController::class, 'createRecord']);

Route::get('{VisitorID}/detailsRecord', [VisitorRecordController::class, 'detailsRecord']);

Route::get('{VisitorID}/editRecord', [VisitorRecordController::class, 'editRecord']);

Route::post('{VisitorID}/updateRecord', [VisitorRecordController::class, 'updateRecord']);

Route::get('{VisitorID}/deleteRecord', [VisitorRecordController::class, 'deleteRecord']);

Route::get('{VisitorID}/destroyRecord', [VisitorRecordController::class, 'destroyRecord']);

//Staff Table

Route::get('/viewStaff', [StaffController::class, 'viewStaff']);

Route::get('/addStaff', [StaffController::class, 'addStaff']);

Route::post('/createStaff', [StaffController::class, 'createStaff']);

Route::get('{VisitorID}/detailsStaff', [StaffController::class, 'detailsStaff']);

Route::get('{VisitorID}/editStaff', [StaffController::class, 'editStaff']);

Route::post('{VisitorID}/updateStaff', [StaffController::class, 'updateStaff']);

Route::get('{VisitorID}/deleteStaff', [StaffController::class, 'deleteStaff']);

Route::get('{VisitorID}/destroyStaff', [StaffController::class, 'destroyStaff']);

//System Settings Table

Route::get('/viewSetting', [SettingsController::class, 'viewSetting']);

Route::get('/addSetting', [SettingsController::class, 'addSetting']);

Route::post('/createSetting', [SettingsController::class, 'createSetting']);

Route::get('{SettingID}/editSetting', [SettingsController::class, 'editSetting']);

Route::post('{SettingID}/updateSetting', [SettingsController::class, 'updateSetting']);

Route::get('{SettingID}/deleteSetting', [SettingsController::class, 'deleteSetting']);

Route::get('{SettingID}/destroySetting', [SettingsController::class, 'destroySetting']);

//Account Table

Route::get('/viewAccount', [AccountController::class, 'viewAccount']);

Route::get('/addAccount', [AccountController::class, 'addAccount']);

Route::post('/createAccount', [AccountController::class, 'createAccount']);

Route::get('{AccountID}/editAccount', [AccountController::class, 'editAccount']);

Route::post('{AccountID}/updateAccount', [AccountController::class, 'updateAccount']);

Route::get('{AccountID}/deleteAccount', [AccountController::class, 'deleteAccount']);

Route::get('{AccountID}/destroyAccount', [AccountController::class, 'destroyAccount']);

//Flag Discrepancy Table

Route::get('/viewDiscrepancy', [DiscrepancyController::class, 'viewDiscrepancy']);

Route::get('/addDiscrepancy', [DiscrepancyController::class, 'addDiscrepancy']);

Route::post('/createDiscrepancy', [DiscrepancyController::class, 'createDiscrepancy']);

Route::get('{DiscrepancyID}/editDiscrepancy', [DiscrepancyController::class, 'editDiscrepancy']);

Route::post('{DiscrepancyID}/updateDiscrepancy', [DiscrepancyController::class, 'updateDiscrepancy']);

Route::get('{DiscrepancyID}/deleteDiscrepancy', [DiscrepancyController::class, 'deleteDiscrepancy']);

Route::get('{DiscrepancyID}/destroyDiscrepancy', [DiscrepancyController::class, 'destroyDiscrepancy']);

//Visitor Log Table

Route::get('/viewLog', [LogController::class, 'viewLog']);

Route::get('/addLog', [LogController::class, 'addLog']);

Route::post('/createLog', [LogController::class, 'createLog']);

Route::get('{VisitorLogID}/editLog', [LogController::class, 'editLog']);

Route::post('{VisitorLogID}/updateLog', [LogController::class, 'updateLog']);

Route::get('{VisitorLogID}/deleteLog', [LogController::class, 'deleteLog']);

Route::get('{VisitorLogID}/destroyLog', [LogController::class, 'destroyLog']);

//Dashboard

Route::get('/dashboard', [DashboardController::class, 'index']);

// Login

Route::get('/login', [AuthController::class, 'loginPage']);

Route::post('/loginUser', [AuthController::class, 'login']);

// Register

Route::get('/register', [AuthController::class, 'registerPage']);

Route::post('/registerUser', [AuthController::class, 'register']);

// Logout

Route::get('/logout', [AuthController::class, 'logout']);
