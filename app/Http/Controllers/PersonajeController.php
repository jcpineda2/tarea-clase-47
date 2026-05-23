<?php

namespace App\Http\Controllers;

use App\Models\Personaje;
use Illuminate\Http\Request;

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

        Personaje::create([...$request->all(), "user_id"=> auth()->id()]);
    }

    /**
     * Display the specified resource.
     */
    public function show(String $id)
    {
        $personaje= Personaje::find($id);
        return view("detalle-personajes",compact('personaje'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Personaje $personaje)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Personaje $personaje)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Personaje $personaje)
    {
        //
    }
}
