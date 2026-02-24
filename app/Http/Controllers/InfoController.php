<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// PASTIKAN NAMA CLASS INI ADALAH InfoController
class InfoController extends Controller 
{
    public function halo()
    {
        return "Halo! Ini adalah respon dari InfoController.";
    }
}