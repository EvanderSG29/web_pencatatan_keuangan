<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategorieController extends Controller
{
    //
    public function index()
    {
        return view('kategori.index');
    }
}
