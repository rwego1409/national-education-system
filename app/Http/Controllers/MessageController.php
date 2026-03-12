<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $messages = collect([]);
        return view('messages.index', compact('messages'));
    }

    public function show($id)
    {
        return view('messages.show');
    }

    public function store(Request $request)
    {
        return back();
    }
}
