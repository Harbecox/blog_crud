<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Http\Resources\CommentResource;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{

    public function index()
    {
        return response()->json(PostResource::collection(Post::all()));
    }


    public function store(PostRequest $request)
    {
        $post = Post::create($request->validated());
        return response()->json(PostResource::make($post));
    }

    public function show(string $id)
    {
        $post = Post::query()->where('id',$id)->firstOrFail();
        return response()->json(PostResource::make($post));
    }

    public function update(PostRequest $request, string $id)
    {
        Post::query()->where('id',$id)->update($request->validated());
        return response()->json(true);
    }

    public function destroy(string $id)
    {
        Post::query()->where('id',$id)->delete();
        return response()->json(true,204);
    }

    public function comments($id)
    {
        return Response()->json(
            CommentResource::collection(Post::query()->where('id',$id)->firstOrFail()->comments)
        );
    }
}
