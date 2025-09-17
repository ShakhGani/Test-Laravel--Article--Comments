<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ArticleController extends Controller
{
    public function index(): JsonResponse
    {
        $articles = Article::select('id', 'title', 'author', 'created_at')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($articles);
    }

    public function show($id): JsonResponse
    {
        $article = Article::with(['comments' => function($query) {
            $query->orderBy('created_at', 'desc');
        }])->find($id);

        if (!$article) {
            return response()->json(['error' => 'Статья не найдена'], 404);
        }

        return response()->json($article);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'author' => 'nullable|string|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $article = Article::create($validator->validated());

        return response()->json($article, 201);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $article = Article::find($id);

        if (!$article) {
            return response()->json(['error' => 'Статья не найдена'], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'author' => 'nullable|string|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $article->update($validator->validated());

        return response()->json($article);
    }

    public function destroy($id): JsonResponse
    {
        $article = Article::find($id);

        if (!$article) {
            return response()->json(['error' => 'Статья не найдена'], 404);
        }

        $article->delete();

        return response()->json(['message' => 'Статья успешно удалена']);
    }
}