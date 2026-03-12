<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeacherTimetableController extends Controller
{
    public function view()
    {
        return view('timetable.view');
    }
}
