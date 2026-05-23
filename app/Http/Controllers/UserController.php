<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Rules\PalabrasProhibidas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
            "name" => ["required","min:2","max:64", new PalabrasProhibidas],
            "email" => "required|email",
            "fecha_nac" => "required|date",
            "password" =>"required|min:6"
        ]);


        User::create($peticion->all());

        return redirect("/personaje",201);

    }

    public function authenticate(Request $peticion){

        $peticion->validate([
            "email" => "required|email",
            "password" => "required|min:6"
        ]);

        $usuario = User::where("email", $peticion->input("email"))->first();

        if($usuario && Hash::check($peticion->input("password"), $usuario->password)){
            Auth::login($usuario);
            return redirect("/personaje");
        }

        return back()->withErrors([
            "email" => "Las credenciales no coinciden con nuestros registros",
        ]);
    }

    public function logout(){
        Auth::logout();
        return redirect("/login ");
    }
}
