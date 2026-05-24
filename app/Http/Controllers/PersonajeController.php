<?php

namespace App\Http\Controllers;

use App\Models\Personaje;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PersonajeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $personajes = Personaje::all();

        return view("personajes", compact('personajes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth()->check()) {
            return redirect("/login")->with("error", "Debes estar autenticado para ver crear personajes");
        }
        return view("agregar-personaje");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->check()) {
            return redirect("/login")->with("error", "Debes estar autenticado para ver crear personajes");
        }
        $request->validate([
            "nombre" => "required|min:2",
            "imagen" => "required",
            "ki" => "required|min:0",
            "raza" => "required|min:2",
            "descripcion" => "required|min:2 ",
        ]);

        Personaje::create([...$request->all(), "user_id" => auth()->id()]);
    }

    /**
     * Display the specified resource.
     */
    public function show(String $id)
    {
        $personaje = Personaje::find($id);
        return view("detalle-personaje", compact('personaje'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $id)
    {
        if (Auth::check()) {
            $personaje = Personaje::find($id);
            return view("editar-personaje", compact('personaje'));
        } else {
            return view("login");
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $peticion, String $id)
    {
        if (!Auth::check()) {
            return view("login");
        }
        $personaje = Personaje::findOrFail($id);
        $personaje->nombre = $peticion->input("nombre");
        $personaje->raza = $peticion->input("raza");
        $personaje->ki = $peticion->input("ki");
        $personaje->imagen = $peticion->input("imagen");
        $personaje->descripcion = $peticion->input("descripcion");

        $personaje->save();

        return view("detalle-personaje", compact('personaje'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(String $id)
    {
        if (!Auth::check()) {
            return view("login");
        }
        Personaje::destroy($id);
        return redirect("/personaje", 201);
    }
}
