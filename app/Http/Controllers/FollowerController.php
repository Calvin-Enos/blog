<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;

class FollowerController extends Controller
{
    public function followUnfollow(User $user): JsonResponse
    {
        $followerId = auth()->id();

        abort_if($followerId === $user->id, 403, 'You cannot follow yourself.');

        if ($user->followers()->whereKey($followerId)->exists()) {
            $user->followers()->detach($followerId);
            $following = false;
        } else {
            try {
                $user->followers()->attach($followerId, ['created_at' => now()]);
            } catch (UniqueConstraintViolationException) {
                // Concurrent request already created the row: state is "following".
            }
            $following = true;
        }

        return response()->json([
            'following' => $following,
            'followersCount' => $user->followers()->count(),
        ]);
    }
}
