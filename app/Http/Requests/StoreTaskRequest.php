<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // return false;
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            'title'=>['required','string','max:255'],
            'description'=>['required','string'],
            'due_date'=>['required','date','after_or_equal:today'],

            'status'=>['required',Rule::in(['todo','in_progress','done'])],

            // Validation de la relation Many to Many
            'assigned_to'=>['array'],
            // Chaque ID dans le tableau doit ètre un uuid valide qui existe dans la table membre
            'assigned_to.*'=>['uuid','exists:members,id'],
        ];
    }
}
