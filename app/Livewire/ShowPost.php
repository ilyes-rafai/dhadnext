<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;

class ShowPost extends Component
{
    public Post $post;

    public function mount(Post $post)
    {
        // Only allow viewing published posts
        if ($post->status !== 'published') {
            abort(404);
        }
        $this->post = $post;
    }

    public function render()
    {
        return view('livewire.show-post')
            ->layout('components.layouts.app', ['title' => $this->post->title]);
    }
}
