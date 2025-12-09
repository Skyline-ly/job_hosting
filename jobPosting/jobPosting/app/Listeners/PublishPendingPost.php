<?php

namespace App\Listeners;

use App\Models\Post;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Registered;

class PublishPendingPost
{
    /**
     * Handle the event (Login or Registered).
     * Laravel will pass either Login or Registered event.
     */
    public function handle($event)
    {
        // session() helper unavailable in plain listener here unless using global helper:
        $pending = session('pending_post');

        if ($pending && auth()->check()) {
            Post::create([
                'title'   => $pending['title'],
                'content' => $pending['content'],
                'user_id' => auth()->id(),
            ]);

            session()->forget('pending_post');
        }
    }
}
