<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Http\Resources\CommentResource;
use App\Http\Resources\PostResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return response()->json(UserResource::collection(User::all()));
    }

    public function store(UserRequest $request)
    {
        $user = User::create($request->validated());
        return response()->json(UserResource::make($user));
    }

    public function show(string $id)
    {
        return response()->json(UserResource::make(User::query()->where('id',$id)->firstOrFail()));
    }


    public function update(UserRequest $request, string $id)
    {
        User::query()->where('id',$id)->update($request->validated());
        return response()->json(true);
    }


    public function destroy(string $id)
    {
        User::query()->where('id',$id)->delete();
        return response()->json(true,204);
    }

    public function posts($id)
    {
        return Response()->json(
            PostResource::collection(PostResource::collection(User::query()->where('id',$id)->firstOrFail()->posts))
        );
    }

    public function comments($id)
    {
        return Response()->json(
            CommentResource::collection(CommentResource::collection(User::query()->where('id',$id)->firstOrFail()->comments))
        );
    }
}
