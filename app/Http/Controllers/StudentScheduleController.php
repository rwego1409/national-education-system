<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentScheduleController extends Controller
{
    public function view()
    {
        return view('schedule.view');
    }
}
