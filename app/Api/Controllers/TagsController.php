<?php

declare(strict_types=1);

namespace App\Api\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TagsController extends Controller {
    public function __construct() {}

    public function list(): JsonResponse {
        $tags = Tag::all();

        return response()->json($tags);
    }

    public function create(Request $request): JsonResponse {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Données invalides.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        $tag = new Tag([
                'name' => $data['name'],
            ]);
        $tag->save();

        return response()->json([
            'message' => 'Tag créé',
            'tag' => $tag,
        ], 201);
    }
}
