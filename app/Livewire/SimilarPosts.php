<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;

class SimilarPosts extends Component
{
    public $post;

    public function render()
    {
        return view('livewire.similar-posts', [
            'posts' => Post::with('category', 'tags')
                ->withCount([
                    'comments' => function ($query) {
                        $query->where('is_visible', true);
                    }
                ])->where('status', 'published')
                ->where('category_id', $this->post->category_id)
                ->where('id', '!=', $this->post->id)
                ->latest('published_at')
                ->take(6) // Display top 6
                ->get(),
        ]);
    }
}
