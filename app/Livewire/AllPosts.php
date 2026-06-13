<?php

namespace App\Livewire;

use App\Models\Tag;
use App\Models\Post;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class AllPosts extends Component
{
    use WithPagination;

    public $selectedCategory = null;
    public $selectedTag = null;
    public $search = '';

    public function updatedSelectedCategory()
    {
        $this->resetPage();
    }
    public function updatedSelectedTag()
    {
        $this->resetPage();
    }
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        if (request()->has('tag')) {
            $tag = Tag::where('slug', request('tag'))->first();
            $this->selectedTag = $tag?->id;
        }

        if (request()->has('search')) {
            $this->search = request('search');
        }
    }

    public function clearFilters()
    {
        $this->reset(['selectedCategory', 'selectedTag', 'search']);
        $this->resetPage();
    }

    public function render()
    {
        $query = Post::query()
            ->with(['category', 'tags'])
            ->withCount([
                'comments' => function ($query) {
                    $query->where('is_visible', true);
                }
            ])
            ->where('status', 'published')
            ->latest('published_at');

        // 1. Multilingual Search Filter
        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('title_en', 'like', '%' . $this->search . '%')
                    // ->orWhere('title_ar', 'like', '%' . $this->search . '%')
                    // ->orWhere('title_fr', 'like', '%' . $this->search . '%')
                    // Search in JSON content columns
                    ->orWhere('content_en', 'like', '%' . $this->search . '%')
                    // ->orWhere('content_ar', 'like', '%' . $this->search . '%')
                    // ->orWhere('content_fr', 'like', '%' . $this->search . '%')
                ;
            });
        }

        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        if ($this->selectedTag) {
            $query->whereHas('tags', function ($q) {
                $q->where('tags.id', $this->selectedTag);
            });
        }

        return view('livewire.all-posts', [
            'posts' => $query->paginate(8),
            // Use the current locale to sort the categories/tags list if needed
            'categories' => Category::has('posts')->get(),
            'tags' => Tag::has('posts')->get(),
        ])->layout('components.layouts.app');
    }
}
