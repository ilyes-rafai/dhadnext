<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;

class LatestPosts extends Component
{
    public function render()
    {
        return view('livewire.latest-posts', [
            'posts' => Post::with('category', 'tags')
                ->withCount([
                    'comments' => function ($query) {
                        $query->where('is_visible', true);
                    }
                ])
                ->where('status', 'published')
                ->latest('published_at')
                ->take(6) // Display top 6
                ->get(),
        ]);
    }
}
