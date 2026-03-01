<?php

namespace App\Services;

use App\Models\Task;

class TaskService
{
    public function createTask(array $data, string $creatorId): Task
    {
        $task = Task::create([
            'title'=>$data['title'],
            'description'=>$data['description'],
            'due_date'=>$data['due_date'],
            'status'=>$data['status'],
            'created_by'=>$creatorId,
        ]);

        //Si on a reçu des membres à assigner, on remplit la table pivot
        if (isset($data['assigned_to']) && is_array($data['assigned_to'])){
            $task->assigners()->attach($data['assigned_to']);
        }

        $task->load('assigners');


        return $task;
    }

    public function getTasks(array $filters){
        //on prepare la requète et on charge la relation
        $query = Task::query()->with('assigners');

        // 1-Filtre Status
        if(!empty($filters['status'])){
            $query->where('status',$filters['status']);
        }

        // 2-Filtre Date d'échéance
        if(!empty($filters['due_date'])){
            $query->whereDate('due_date',$filters['due_date']);
        }

        // 3-Filtre Membre assigné en passant par la table pivot

        if(!empty($filters['member'])){
            $query->whereHas('assigners', function($q) use ($filters){
                $q->where('members.id',$filters['member']);
            });
        }

        //une pagination de 10 par page
        return $query->paginate(10);
    }

    public function deleteTask(string $taskId)
    {
        // on verifie si la tâche , si 'non' on renvoie une erreur 404 not found
        $task = Task::findOrFail($taskId);

        $task->delete();
        // grâce à la table pivot 'cascadeOnDelete' PostgreSql va s'occuper de supprimer tout seul les liaisons
    }

}