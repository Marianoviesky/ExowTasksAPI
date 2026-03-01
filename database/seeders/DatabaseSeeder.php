<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Member;
use App\Models\Task;
use App\Models\Team;
use Database\Factories\TeamFactory;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // On crée 3 équipes fausses
        $teams = Team::factory(4)->create();

        // On crée une liste pour collectioner tous les membres

        $allMembers= collect();


        // On crée 4 membres pour chaque équipe
        foreach ($teams as $team) {
            $members = Member::factory(5)->create([
                      // on relie les membres à chaque équipes
                      'team_id'=>$team->id
            ]);

            // on ajoute nos 4 membres à la liste
            $allMembers = $allMembers->merge($members);
        }


        // On crée 20 tàches
        foreach (range(1,20) as $index) {

            // On fait d'un membre au hasard le créateur d'une tàche

            $creator = $allMembers->random();

            $task = Task::factory()->create([
                'created_by'=> $creator->id // Clé étrangère du membre
            ]);
            //  la relation Many-To-Many où une tàche est assignée à plusieurs membres
            $assignees = $allMembers->random(rand(1,3))->pluck('id');

            // La méthode attach() va écrire dans la table member_task

            $task->assigners()->attach($assignees);
        }


    }
}
