<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.form');
    }

    public function contact(Request $request)
    {
        $validated = validator($request->all(),[
            'name' => 'required|string',
            'email' => 'required|email',
            'message' => 'required|string',
        ])->validate();

        return view('contact.thanks',[
            'name' => $validated['name'],
            'email' => $validated['email'],
            'message' => $validated['message'],
        ]);
    }
}