<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    //
    public function index()
    {
        return view('contact.form');
    }

    public function store(Request $request)
    {

        return view(
            'contact.thanks',
            [
                'name' => $request->name,
                'email' => $request->email,
                'message' => $request->message,
            ]
        );
    }
}
