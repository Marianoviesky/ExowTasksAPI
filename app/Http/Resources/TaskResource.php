<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'title'=>$this->title,
            'description'=>$this->description,
            'status'=>$this->status,
            'due_date'=>$this->due_date->format('Y-m-d'),//on s'assure du format par mesure preventive
            'created_by'=>$this->created_by,

            //On renvoie un tableau contenant uniquement les ID et le nom des personnes assignées

            'assigners'=> $this->whenLoaded('assigners', function(){
                return $this->assigners->map(function($member){
                    return [
                        'id'=>$member->id,
                        'name'=>$member->first_name .''.$member->last_name
                    ];
                });
            }),

            'created_at' =>$this->created_at->toDateTimeString(),

        ];

    }
}
