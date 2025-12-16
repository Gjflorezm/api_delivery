<?php

namespace App\Http\Controllers;
use App\Models\Camioneros;
use App\Models\Paquete;
use App\Models\DetallePaquete;
use OpenApi\Annotations as OA;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
class CamionerosController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/camioneros",
     *      operationId="getCamionerosList",
     *      tags={"Camioneros"},
     *      summary="Get list of camioneros",
     *      description="Returns list of camioneros",
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation"
     *       ),
     *       @OA\Response(response=400, description="Bad request"),
     *       @OA\Response(response=404, description="Resource Not Found"),
     * )
     */
    public function index()
    {
     $camioneros = Camioneros::paginate(10);
     return response()->json([
        "Sucess" => true,
        "Data"=> $camioneros
     ],201);
    }

    /**
     * @OA\Post(
     *      path="/api/camioneros",
     *      operationId="storeCamionero",
     *      tags={"Camioneros"},
     *      summary="Store new camionero",
     *      description="Returns camionero data",
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Successful operation",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=400,
     *          description="Bad Request"
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation Error"
     *      )
     * )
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
     * @OA\Get(
     *      path="/api/camioneros/{id}",
     *      operationId="getCamioneroById",
     *      tags={"Camioneros"},
     *      summary="Get camionero information",
     *      description="Returns camionero data",
     *      @OA\Parameter(
     *          name="id",
     *          description="Camionero id",
     *          required=true,
     *          in="path",
     *          @OA\Schema(
     *              type="string"
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=400,
     *          description="Bad Request"
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Resource Not Found"
     *      )
     * )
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
     * @OA\Put(
     *      path="/api/camioneros/{id}",
     *      operationId="updateCamionero",
     *      tags={"Camioneros"},
     *      summary="Update existing camionero",
     *      description="Returns updated camionero data",
     *      @OA\Parameter(
     *          name="id",
     *          description="Camionero id",
     *          required=true,
     *          in="path",
     *          @OA\Schema(
     *              type="string"
     *          )
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=400,
     *          description="Bad Request"
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Resource Not Found"
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation Error"
     *      )
     * )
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

    /**
     * @OA\Get(
     *      path="/api/camioneros/{id}/paquetes",
     *      operationId="getCamioneroPaquetes",
     *      tags={"Camioneros"},
     *      summary="Get list of packages for a camionero",
     *      description="Returns list of packages with nested relations",
     *      @OA\Parameter(
     *          name="id",
     *          description="Camionero id",
     *          required=true,
     *          in="path",
     *          @OA\Schema(
     *              type="string"
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=404,
     *          description="Resource Not Found"
     *      )
     * )
     */
    function listarPaquetes($id){
        $paquetes = Paquete::with(['camionero', 'estado', 'detalle.tipoMercancia'])
            ->where('camionero_id', $id)
            ->get();
            
        return response()->json([
            "success" => true,
            "data" => $paquetes
         ], 200);
    }

    /**
     * @OA\Get(
     *      path="/api/paquetes/{id}",
     *      operationId="getPaqueteDetail",
     *      tags={"Paquetes"},
     *      summary="Get package details",
     *      description="Returns package info with all relations",
     *      @OA\Parameter(
     *          name="id",
     *          description="Paquete id",
     *          required=true,
     *          in="path",
     *          @OA\Schema(
     *              type="string"
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=404,
     *          description="Resource Not Found"
     *      )
     * )
     */
    public function verDetallePaquete($id){
        $paquete = Paquete::with(['camionero', 'estado', 'detalle.tipoMercancia'])->find($id);
        
        if (!$paquete) {
            return response()->json([
                "success" => false, 
                "message" => "Paquete no encontrado"
            ], 404);
        }
        return response()->json([
            "success" => true,
            "data" => $paquete
        ], 200);
    }
}