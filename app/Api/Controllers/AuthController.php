<?php
declare(strict_types=1);

namespace App\Api\Controllers;

use \App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function __construct() {

    }

    public function login(Request $request): JsonResponse {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
        $data = $validator->validated();

        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json([
                'message' => 'L\'authentification a échouée',
            ], 401);
        }

        return response()->json([
            'message' => "Bienvenue",
            'token' => $user->createToken('auth_token')->plainTextToken,
        ], 200);

    }

    public function logout(Request $request): JsonResponse {

        /** @var User $user */
        $user = $request->user();
        $user->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnecté'
        ], 200);

    }
}
