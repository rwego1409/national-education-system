<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        $grades = collect([]);
        return view('grades.index', compact('grades'));
    }

    public function store(Request $request)
    {
        return back();
    }
}
