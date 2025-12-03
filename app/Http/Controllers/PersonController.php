<?php

namespace App\Http\Controllers;

use App\Models\PersonModel;
use Illuminate\Http\Request;


class PersonController extends Controller
{
    public function viewPerson() {
    $Visitor = new PersonModel();
    $dbResults = $Visitor->PersonDetails();

    $data = [
      'Person' => $dbResults,
    ];
    return view('Person_Being_Visited/ViewPerson', $data);
  }

  public function addPerson() {
    return view('Person_Being_Visited/AddPerson');
  }

  public function createPerson(Request $request) {
    $PersonID = $request->input('PersonID');
    $Name = $request->input('Name');
    $Department = $request->input('Department');

    $model = new PersonModel();
    $model->CreatePersonDetails($PersonID, $Name, $Department);
    return redirect('/add');
  }

  public function detailsPerson($PersonID) {
    $Person = new PersonModel();
    $results = $Person->EditPersonDetails($PersonID);

    $data = [
      'PersonInfo' => $results,
    ];
    return view('Person_Being_Visited/PersonDetails', $data);
  }

  public function editPerson($PersonID) {
    $Person = new PersonModel();
    $results = $Person->EditPersonDetails($PersonID);

    $data = [
      'PersonInfo' => $results,
    ];
    return view('Person_Being_Visited/EditPerson', $data);
  }

  public function updatePerson($PersonID, Request $request) {
    $Name = $request->input('Name');
    $Department = $request->input('Department');

    $model = new PersonModel();
    $model->UpdatePersonDetails($Name, $Department, $PersonID);
    return redirect('/viewPerson');
  }

  public function deletePerson($PersonID) {
    $Person = new PersonModel();
    $results = $Person->EditPersonDetails($PersonID);

    $data = [
      'PersonInfo' => $results,
    ];
    return view('Person_Being_Visited/DeletePerson', $data);
  }

  public function destroyPerson($PersonID) {
    $model = new PersonModel();
    $model->DeletePersonDetails($PersonID);
    return redirect('/viewPerson');
  }
}
