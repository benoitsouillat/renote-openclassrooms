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

    public function details(Note $note): JsonResponse {
        return response()->json($note);
    }

    public function create(Request $request): JsonResponse {
        $validator = Validator::make($request->all(), [
            'text' => ['required', 'string'],
            'tag_id' => ['required', 'integer', 'exists:tags,id'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Données invalides.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $user = $request->user();

        $note = new Note(
            [
                'user_id' => $user->id,
                'text' => $data['text'],
                'tag_id' => $data['tag_id'],
            ]
        );
        $note->save();
        return response()->json([
            'message' => 'Note ajoutée',
            'note' => $note,
        ], 201);

    }

    public function update(Request $request, Note $note): JsonResponse {
        $validator = Validator::make($request->all(), [
            'text' => ['required', 'string'],
            'tag_id' => ['required', 'integer', 'exists:tags,id'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => "Données invalides",
                'errors'  => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();
        $note->update($data);

        return response()->json([
            'message' => "Votre note a bien été modifiée",
            'note' => $note,
        ], 200);
    }

    public function delete(Note $note): JsonResponse {
        $note->delete();
        return response()->json([
            'message' => "Votre note a bien été supprimée",
        ], 204);
    }
}
