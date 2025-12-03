<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index() 
    {
        $visitors = DB::table('visitors')->count();
        $staff = DB::table('staff')->count();
        $records = DB::table('visitor_record')->where('RecordStatus', 'Active')->count();
        $flags = DB::table('flag_discrepancy')->count();

        return view('dashboard', compact('visitors','staff','records','flags'));
    }

    public function construct() {
    if (!session('logged_in')) {
        return redirect('/login')->send();
    }
    }

}
