<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException as ValidationValidationException;

class AuthController extends Controller
{

    public function login(Request $request)
    {
        //1-Validation d'entrée
        $request->validate([
            'email'=>'required|email',
            'password'=>'required',
        ]);

        //2- Chercher le membre
        $member = Member::where('email',$request->email)->first();


        // 3- Vérifier le mot de passe

        if (! $member || ! Hash::check($request->password, $member->password)){
            throw ValidationValidationException::withMessages([
                'email'=>['Les identifiants sont incorrects.']
            ]);
        }

        // 4-Génerer le token Sanctum qu'on nommera 'api-token'
        $token = $member ->createToken('api-token')->plainTextToken;

        //5- Renvoie de la réponse Json

        return response()->json([
            'message'=>'connexion réussie',
            'member'=> $member,
            'token' => $token,
        ]);
    }


    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message'=>'Déconnexion réussie',]);
    }
}
