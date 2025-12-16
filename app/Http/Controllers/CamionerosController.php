<?php

namespace App\Http\Controllers;
use App\Models\Camioneros;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
class CamionerosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
     $camioneros = Camioneros::paginate(2);
     return response()->json([
        "Sucess" => true,
        "Data"=> $camioneros
     ],201);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validaciones = Validator::make($request->all(),[
             "documento" => "required|string|unique:camioneros,documento", 
             "nombre"=> "required|string",
             "apellido"=> "required|string",
             "fecha_nacimiento"=> "required|string",
             "licencia"=> "required|string",
             "telefono"=> "required|string"
        ]);
        if ($validaciones->fails()){
           return response()->json([
            "success"=> false, 
            "mensaje"=> "Validar datos ingresados", 
            "errors"=> $validaciones->errors()
           ],422) ;
        }
        $camioneros = Camioneros::create([
            "documento" => $request->documento,
            "nombre"=> $request->nombre,
            "apellido" => $request->apellido,
            "fecha_nacimiento"=> $request->fecha_nacimiento,
            "licencia" => $request->licencia,
            "telefono"=> $request->telefono
        ]);
        return response()->json([
                'success' => true,
                'message' => 'Informacion de Camionero Creada',
                'data' => $camioneros
            ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $camioneros)
    {
        $camioneros = Camioneros::findOrFail($camioneros);
        return response()->json([
        "Sucess" => true,
        "Data"=> $camioneros
     ],201);
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, string $id)
    {
         $validaciones = Validator::make($request->all(),[
            "documento" => "required|string", 
            "nombre"=> "required|string",
            "apellido" => "required|string", 
            "fecha_nacimiento"=> "required|string",
            "licencia" => "required|string", 
            "telefono"=> "required|string"
        ]);
        if ($validaciones->fails()){
           return response()->json([
            "success"=> false, 
            "mensaje"=> "Validar datos ingresados", 
            "errors"=> $validaciones->errors()
           ],422) ;
        }
        try{
            $camioneros = Camioneros::findOrFail($id);
            $camioneros->update($request->all());
            return response()->json([
                'success' => true,
                'message' => 'Informacion de Camionwero Actualizada',
                'data' => $camioneros
            ], 201);
        }catch(\Exception $e){
            return response()->json([
                'success' => true,
                'message' => 'Informacion de Camion Actualizada',
                'data' => $e
            ], 404);
        }
        }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}