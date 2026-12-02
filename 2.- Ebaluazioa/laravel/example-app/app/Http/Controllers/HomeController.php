<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index()
    {
        //return view('home.index');

        //  return 'Kaixo, kontroladoretik';
        $users = ['Jon' => 1, 'Ane' => 2];
        //$users = [];
        return view('home.index', compact('users'));
    }

    public function welcome(string $name = 'Gonbidatua')
    {
        return view('home.welcome', compact('name'));
        //return view('home.welcome', ['name' => $name]);

        // $kategoria = 'programazioa';
        // return view('home.welcome', ['name' => $name, 'kategoria' => $kategoria]);
        // return view('home.welcome', compact('name', 'kategoria'));
    }
}
