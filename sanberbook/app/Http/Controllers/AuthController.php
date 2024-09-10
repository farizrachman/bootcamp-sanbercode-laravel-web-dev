<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function daftar() {
        return view('page.daftar');
    }

    public function home(Request $request) {
        // dd($request)->input('firstname');
        $firstname = $request->input('firstname');
        $lastname = $request->input('lastname');

        return view('page.home', [
            'firstname' => $firstname,
            'lastname' => $lastname
        ]);
    }
}
