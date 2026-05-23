<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function login()
    {
        return view("login");
    }

    public function registro()
    {
        return view("registro");
    }

    public function store(Request $peticion){
        $peticion->validate([
            "nombre" => "required|min:2|max:64",
            "correo" => "required|email",
            "fecha_nac" => "required|date",
            "clave" =>"required|min:6"
        ]);

        User::create([

        ]);
    }
}
