<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Post;
use App\Models\Comment; // Added import
use App\Models\Tag;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BlogStats extends BaseWidget
{
    protected function getStats(): array
    {
        // Comment Logic
        $approvedCount = Comment::where('is_visible', true)->count();
        $pendingCount = Comment::where('is_visible', false)->count();

        // Top 3 Tags Logic (Many-to-Many)
        // We get the names and the count of associated posts
        $topTags = Tag::withCount('posts')
            ->orderBy('posts_count', 'desc')
            ->take(3)
            ->get()
            ->map(fn($tag) => "{$tag->name} ({$tag->posts_count})")
            ->implode(' - ');
        // Top 3 Categories Logic (One-to-Many)
        $topCategories = Category::withCount('posts')
            ->orderBy('posts_count', 'desc')
            ->take(3)
            ->get()
            ->map(fn($cat) => "{$cat->name} ({$cat->posts_count})")
            ->implode(' - ');

        return [
            // --- OLD DATA PRESERVED ---
            Stat::make('Total Catégories', Category::count())
                ->description('Sujets organisés')
                ->descriptionIcon('heroicon-m-tag')
                ->color('info'),

            Stat::make('Total Posts', Post::count())
                ->description('Articles publiés et brouillons')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('success')
                ->chart([7, 2, 10, 3, 15, 4, 17]),

            Stat::make('Posts Publiés', Post::where('status', 'published')->count())
                ->description('Contenu en ligne')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('danger'),

            // --- NEW COMMENT STATS ---
            Stat::make('Commentaires', Comment::count())
                ->description($approvedCount . ' approuvés / ' . $pendingCount . ' en attente')
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color($pendingCount > 0 ? 'warning' : 'success')
                ->chart(Comment::latest()->take(7)->pluck('id')->toArray()),

            // --- Categories Stat ---
            Stat::make('Top 3 Categories', Category::count())
                ->description($topCategories ?: 'Aucune catégorie')
                ->descriptionIcon('heroicon-m-rectangle-group')
                ->color('info'),

            // --- Tags Stat ---
            Stat::make('Top 3 Tags', Tag::count())
                ->description($topTags ?: 'Aucun tag utilisé')
                ->descriptionIcon('heroicon-m-hashtag')
                ->color('gray'),
        ];
    }
}
