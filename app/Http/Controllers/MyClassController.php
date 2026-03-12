<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MyClassController extends Controller
{
    public function index()
    {
        return view('my-classes.index');
    }
}
