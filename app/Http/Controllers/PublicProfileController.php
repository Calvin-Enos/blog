<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class PublicProfileController extends Controller
{
    public function show(User $user)
    {
        $user->loadCount('followers');

        $posts = $user->posts()->latest()->paginate(10);

        $isFollowing = auth()->check()
            && $user->isFollowingBy(auth()->user());

        $canFollow = auth()->check()
            && auth()->id() !== $user->id
            // Same rule as the 'verified' middleware protecting the follow route.
            && (! auth()->user() instanceof MustVerifyEmail || auth()->user()->hasVerifiedEmail());

        return view('profile.show', [
            'user' => $user,
            'posts' => $posts,
            'isFollowing' => $isFollowing,
            'canFollow' => $canFollow,
        ]);
    }
}
