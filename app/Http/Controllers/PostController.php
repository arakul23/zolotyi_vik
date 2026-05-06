<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class PostController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(PostResource::collection(Post::all()));
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        return response()->json(PostResource::make(Post::create($request->validated())));
    }

    public function show(Post $post)
    {
        return PostResource::make($post);
    }

    public function update(UpdatePostRequest $request, Post $post): JsonResponse
    {
        $post->update($request->validated());

        return response()->json(PostResource::make($post->fresh()));
    }

    public function destroy(Post $post): Response
    {
        $post->delete();

        return response()->noContent();
    }
}
