<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Resources\TaskResource;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaskController extends Controller
{
    private TaskService $taskService;

    // L'injection de dépendance
    public function __construct(TaskService $taskService)
    {
        $this->taskService= $taskService ;
    }

    public function index(Request $request) :AnonymousResourceCollection
    {
        // ON récupère tous les paramètres de l'url(?status=todo&member...)
        $filters = $request->only(['status','due_date','member']);

        // on demande au service de faire le travail
        $tasks = $this->taskService->getTasks($filters);

        // On retourne une collection de ressouces
        return TaskResource::collection($tasks);


    }
    public function store(StoreTaskRequest $request)
    {
        // on recupere les données valides
        $validatedData = $request->validated();

        // On récupère l'ID du membre connecté
        $creatorId = $request->user()->id;

        // On passe tous au service
        $task = $this->taskService->createTask($validatedData, $creatorId);

        // On renvoie la réponse suivi d'un code 201

        return response()->json([
            'message'=>'Tâche créee avec succès',
            'data'   => new TaskResource($task),
        ],201);
        // return (new TaskResource($task))
        // ->additional(['message'=>'Tâche créee avec succès'])
        // ->response()
        // ->setStatusCode(201);
    }

    public function destroy($id)
    {
        $this->taskService->deleteTask($id);


        return response()->json([
            'message'=>'Tâche supprimée avec succès'
        ],200);
    }
}
