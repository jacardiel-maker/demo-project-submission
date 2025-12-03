<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\AccountModel;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    private function adminOnly() {
        if (session('Role') != 'Admin') abort(403);
    }

    public function viewAccount() {
        $this->adminOnly();

        $Account= new AccountModel();
        $dbResults = $Account->AccountDetails();

        return view('Account/ViewAccount', ['Account' => $dbResults]);
    }

    public function addAccount() {
        $this->adminOnly();
        return view('Account/AddAccount');
    }

    public function createAccount(Request $request) {
        $this->adminOnly();

        $AccountID = $request->input('AccountID');
        $StaffID = $request->input('StaffID');
        $Username = $request->input('Username');
        $Password = $request->input('Password');
        $Role = $request->input('Role');

        $model = new AccountModel();
        $model->CreateAccountDetails($AccountID, $StaffID, $Username, $Password, $Role);

        return redirect('/viewAccount');
    }
    
    public function editAccount($AccountID) {
        $this->adminOnly();

        $Account = new AccountModel();
        $results = $Account->EditAccountDetails($AccountID);

        return view('Account/EditAccount', ['AccountInfo' => $results]);
    }

    public function updateAccount($AccountID, Request $request) {
        $this->adminOnly();

        $Username = $request->input('Username');
        $Password = $request->input('Password');
        $Role = $request->input('Role');

        $model = new AccountModel();
        $model->UpdateAccountDetails($Username, $Password, $Role, $AccountID);

        return redirect('/viewAccount');
    }

    public function deleteAccount($AccountID) {
        $this->adminOnly();

        $Account = new AccountModel();
        $results = $Account->EditAccountDetails($AccountID);

        return view('Account/DeleteAccount', ['AccountInfo' => $results]);
    }

    public function destroyAccount($AccountID) {
        $this->adminOnly();

        $model = new AccountModel();
        $model->DeleteAccountDetails($AccountID);

        return redirect('/viewAccount');
    }

}
