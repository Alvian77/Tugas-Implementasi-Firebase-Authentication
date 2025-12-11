<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CommentApiController extends Controller
{
    public function store(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'content' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $news = News::find($id);

        if (!$news) {
            return response()->json([
                'status' => 'error',
                'message' => 'News not found'
            ], 404);
        }

        // Get Firebase user data from middleware
        $firebaseUser = $request->input('firebase_user');
        
        // Find or create user based on Firebase email
        $user = \App\Models\User::firstOrCreate(
            ['email' => $firebaseUser['email']],
            [
                'name' => $firebaseUser['name'],
                'password' => bcrypt(str()->random(32)), // Random password since we use Firebase
            ]
        );

        $comment = Comment::create([
            'news_id' => $id,
            'user_id' => $user->id,
            'content' => $request->content,
        ]);

        $comment->load('user');

        return response()->json([
            'status' => 'success',
            'data' => $comment
        ], 201);
    }

    public function destroy(Request $request, $id)
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return response()->json([
                'status' => 'error',
                'message' => 'Comment not found'
            ], 404);
        }

        // Get Firebase user data from middleware
        $firebaseUser = $request->input('firebase_user');
        
        // Find user based on Firebase email
        $user = \App\Models\User::where('email', $firebaseUser['email'])->first();

        if (!$user || $comment->user_id !== $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 403);
        }

        $comment->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Comment deleted successfully'
        ]);
    }
}
