<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    public function store(Request $request, $articleId): JsonResponse
    {
        $article = Article::find($articleId);

        if (!$article) {
            return response()->json(['error' => 'Статья не найдена'], 404);
        }

        $validator = Validator::make($request->all(), [
            'author' => 'nullable|string|max:100',
            'text' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $comment = $article->comments()->create($validator->validated());

        return response()->json($comment, 201);
    }

    public function destroy($id): JsonResponse
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return response()->json(['error' => 'Комментарий не найден'], 404);
        }

        $comment->delete();

        return response()->json(['message' => 'Комментарий успешно удален']);
    }
}