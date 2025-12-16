<?php

namespace App\Http\Controllers;
use App\Models\Camion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
class CamionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
     $camiones = Camion::paginate(2);
     return response()->json([
        "Sucess" => true,
        "Data"=> $camiones
     ],201);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validaciones = Validator::make($request->all(),[
            "placa" => "required|string|unique:camiones,placa", 
            "modelo"=> "required|string"
        ]);
        if ($validaciones->fails()){
           return response()->json([
            "success"=> false, 
            "mensaje"=> "Validar datos ingresados", 
            "errors"=> $validaciones->errors()
           ],422) ;
        }
        $camion = Camion::create([
            "placa" => $request->placa,
            "modelo"=> $request->modelo
        ]);
        return response()->json([
                'success' => true,
                'message' => 'Informacion de Camion Creada',
                'data' => $camion
            ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $camion)
    {
        $camion = Camion::findOrFail($camion);
        return response()->json([
        "Sucess" => true,
        "Data"=> $camion
     ],201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $validaciones = Validator::make($request->all(),[
            "placa" => "required|string", 
            "modelo"=> "required|string"
        ]);
        if ($validaciones->fails()){
           return response()->json([
            "success"=> false, 
            "mensaje"=> "Validar datos ingresados", 
            "errors"=> $validaciones->errors()
           ],422) ;
        }
        try{
            $camion = Camion::findOrFail($id);
            $camion->update($request->all());
            return response()->json([
                'success' => true,
                'message' => 'Informacion de Camion Actualizada',
                'data' => $camion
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
