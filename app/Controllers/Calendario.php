<?php

namespace App\Controllers;

class Calendario extends BaseController
{
    public function index()
    {
        return view('calendario', ['nombre' => session()->get('nombre')]);
    }
}
