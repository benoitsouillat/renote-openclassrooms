<?php
declare(strict_types=1);

namespace App\Api\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function create(Request $request): JsonResponse {

        $validator = Validator::make($request->all(), [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Données invalides.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
        ]);

        return response()->json([
            'message' => 'Utilisateur créé.'
        ], 201);
    }

    public function show(Request $request): JsonResponse {
        // password et remember_token sont exclus grâce à $hidden dans User
        return response()->json($request->user());
    }

    public function profile(Request $request): JsonResponse {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name'     => ['required', 'string', 'max:255'],
            // unique, sauf pour l'utilisateur lui-même (sinon garder son email = "déjà pris")
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            // facultatif : on ne change le mot de passe que s'il est envoyé
            'password' => ['sometimes', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Données invalides.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Le cast 'hashed' du modèle User hashe le mot de passe automatiquement
        $user->update($validator->validated());

        return response()->json([
            'message' => 'Votre profil a bien été modifié.',
            'user'    => $user,
        ], 200);
    }
}
