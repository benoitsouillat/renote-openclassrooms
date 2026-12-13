<?php

declare(strict_types=1);

namespace App\Api\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Note;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NoteController extends Controller {

    public function __construct() {}

    public function list(Request $request): JsonResponse {
        $user = $request->user();
        $notes = Note::where('user_id', $user->id)->get();

        return response()->json($notes);
    }

    public function create(Request $request): JsonResponse {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'tags' => 'integer|min:1',
        ]);

        $user = $request->user();

        $note = new Note();

    }
}
