<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function index()
    {
        return view('timetable.index');
    }

    public function create()
    {
        return view('timetable.create');
    }

    public function store(Request $request)
    {
        return back();
    }

    public function show($id)
    {
        return view('timetable.show');
    }

    public function edit($id)
    {
        return view('timetable.edit');
    }

    public function update(Request $request, $id)
    {
        return back();
    }

    public function destroy($id)
    {
        return back();
    }
}
