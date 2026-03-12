<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MyGradesController extends Controller
{
    public function index()
    {
        $myGrades = collect([]);
        return view('my-grades.index', compact('myGrades'));
    }

    public function show($id)
    {
        return view('my-grades.show');
    }
}
