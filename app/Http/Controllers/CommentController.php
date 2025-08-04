<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        return response()->json(CommentResource::collection(Comment::all()));
    }

    public function store(CommentRequest $request)
    {
        $comment = Comment::create($request->validated());
        return response()->json(CommentResource::make($comment));
    }

    public function show(string $id)
    {
        $comment = Comment::query()->where('id',$id)->firstOrFail();
        return response()->json(CommentResource::make($comment));
    }

    public function update(CommentRequest $request, string $id)
    {
        Comment::query()->where('id',$id)->update($request->validated());
        return response()->json(true);
    }

    public function destroy(string $id)
    {
        Comment::query()->where('id',$id)->delete();
        return response()->json(true,204);
    }
}
