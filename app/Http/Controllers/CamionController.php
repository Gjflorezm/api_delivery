<?php

namespace App\Http\Controllers;
use App\Models\Camion;
use OpenApi\Annotations as OA;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
class CamionController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/camiones",
     *      operationId="getCamionesList",
     *      tags={"Camiones"},
     *      summary="Get list of camiones",
     *      description="Returns list of camiones",
     *      security={{"apiAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent()
     *       ),
     *       @OA\Response(response=401, description="Unauthenticated"),
     * )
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
     * @OA\Post(
     *      path="/api/camiones",
     *      operationId="storeCamion",
     *      tags={"Camiones"},
     *      summary="Store new camion",
     *      description="Returns camion data",
     *      security={{"apiAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"placa","modelo"},
     *              @OA\Property(property="placa", type="string"),
     *              @OA\Property(property="modelo", type="string")
     *          )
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
     *          response=401,
     *          description="Unauthenticated"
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
     * @OA\Get(
     *      path="/api/camiones/{id}",
     *      operationId="getCamionById",
     *      tags={"Camiones"},
     *      summary="Get camion information",
     *      description="Returns camion data",
     *      security={{"apiAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="Camion id",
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
     *      ),
     *       @OA\Response(
     *          response=401,
     *          description="Unauthenticated"
     *      )
     * )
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
     * @OA\Put(
     *      path="/api/camiones/{id}",
     *      operationId="updateCamion",
     *      tags={"Camiones"},
     *      summary="Update existing camion",
     *      description="Returns updated camion data",
     *      security={{"apiAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="Camion id",
     *          required=true,
     *          in="path",
     *          @OA\Schema(
     *              type="string"
     *          )
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"placa","modelo"},
     *              @OA\Property(property="placa", type="string"),
     *              @OA\Property(property="modelo", type="string")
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
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation Error"
     *      ),
     *       @OA\Response(
     *          response=401,
     *          description="Unauthenticated"
     *      )
     * )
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
