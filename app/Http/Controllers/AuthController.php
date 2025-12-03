<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    // ===============================
    // SHOW LOGIN PAGE
    // ===============================
    public function loginPage() {
        return view('auth.login');
    }

    // ===============================
    // SHOW REGISTER PAGE
    // ===============================
    public function registerPage() {
        return view('auth.register');
    }

    // ===============================
    // HANDLE REGISTRATION
    // ===============================
    public function register(Request $req) 
    {
        // CHECK IF USERNAME ALREADY EXISTS
        $exists = DB::table('accounts')
            ->where('Username', $req->Username)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Username already taken. Please choose another username.');
        }

        if ($req->StaffID) {
            // Use existing StaffID
            $StaffID = $req->StaffID;

            // Verify the StaffID exists
            if (!DB::table('staff')->where('StaffID', $StaffID)->exists()) {
                return back()->with('error', 'Staff ID does not exist. Please enter a valid Staff ID or create a new staff.');
            }
        } else {

            // CREATE STAFF FIRST
            $StaffID = DB::table('staff')->insertGetId([
                'Name' => $req->Name,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        
        // CREATE ACCOUNT LINKED TO STAFF
        $AccountID = DB::table('accounts')->insertGetId([
            'StaffID' => $StaffID,
            'Username' => $req->Username,
            'Password' => $req->Password,
            'Role' => $req->Role,
        ]);

        $redirectTo = ($req->source == 'dashboard') ? '/viewAccount' : '/login';

        return redirect($redirectTo)->with('success', "Account created! Staff ID: $StaffID | Account ID: $AccountID");
    }

    // ===============================
    // HANDLE LOGIN
    // ===============================
    public function login(Request $req)
    {
        $user = DB::table('accounts')
            ->where('Username', $req->Username)
            ->where('Password', $req->Password)
            ->first();

        if (!$user) {
            return back()->with('error', 'Invalid username or password.');
        }

        // STORE SESSION
        session([
            'logged_in' => true,
            'AccountID' => $user->AccountID,
            'StaffID' => $user->StaffID,
            'Role' => $user->Role,
            'Username' => $user->Username
        ]);

        return redirect('/dashboard');
    }

    // ===============================
    // LOGOUT
    // ===============================
    public function logout() 
    {
        session()->flush();
        return redirect('/login');
    }
}
