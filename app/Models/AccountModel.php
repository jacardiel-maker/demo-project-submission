<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AccountModel extends Model
{
    public function AccountDetails() {
        return DB::select('Select * From accounts');
    }

    public function CreateAccountDetails($AccountID, $StaffID, $Username, $Password, $Role) {
        return DB::insert('Insert Into accounts (AccountID, StaffID, Username, Password, Role) Values (?, ?, ?, ?, ?)', [$AccountID, $StaffID, $Username, $Password, $Role]);
    }

    public function EditAccountDetails($AccountID) {
        return DB::select('Select * From accounts Where AccountID = ?', [$AccountID]);
    }

    public function UpdateAccountDetails($Username, $Password, $Role, $AccountID) {
        return DB::update('Update accounts Set Username = ?, Password = ?, Role = ? Where AccountID = ?', [$Username, $Password, $Role, $AccountID]);
    }

    public function DeleteAccountDetails($AccountID) {
        return DB::delete('Delete From accounts Where AccountID = ?', [$AccountID]);
    }
}
