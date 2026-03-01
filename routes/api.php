<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::prefix('v1')->group(function (){

    // Route publique
    Route::post('/login' ,[ AuthController::class , 'login']);

    // Routes protégées ( il faut un Token Sanctum valide)
    Route::middleware('auth:sanctum')->group(function (){

        Route::post('/logout' ,[ AuthController::class , 'logout']);



        // Ici on mettra nos routes pour les tâches des Equipes
        Route::get('/me', function(Request $request){
            return $request->user();//Renvoie le membre actuellement connecté
        });

        // Listes des tâches avec filtres et pagination
        Route::get('/tasks', [TaskController::class, 'index']);

        // Créer une nouvelle tâche
        Route::post('/tasks', [TaskController::class, 'store'])->middleware('manager');


        // Actions du manager (supprimer les tâches)
        Route::delete('/tasks/{id}',[TaskController::class,'destroy'])->middleware('manager');






        // Route::delete('/tasks/{id}',function (){
        //     return response()->json(['message'=>'Tâche supprimée parce que je suis le manager']);

        // })->middleware('manager');


    });
});


