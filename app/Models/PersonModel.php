<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PersonModel extends Model
{
    public function PersonDetails() {
        return DB::select('Select * From person_being_visited');
    }

    public function CreatePersonDetails($PersonID, $Name, $Department) {
        return DB::insert('Insert Into person_being_visited (PersonID, Name, Department) Values (?, ?, ?)', [$PersonID, $Name, $Department]);
    }

    public function EditPersonDetails($PersonID) {
        return DB::select('Select * From person_being_visited Where PersonID = ?', [$PersonID]);
    }

    public function UpdatePersonDetails($Name, $Department, $PersonID) {
        return DB::update('Update person_being_visited Set Name = ?, Department = ? Where PersonID = ?', [$Name, $Department, $PersonID]);
    }

    public function DeletePersonDetails($PersonID) {
        return DB::delete('Delete From person_being_visited Where PersonID = ?', [$PersonID]);
    }

}
