<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataDosenController extends Controller
{
     public function index()
    {
        return view('datadosen.datadosen');
    }

    public function create()
    {
        return view('datadosen.create3');
    }
}
