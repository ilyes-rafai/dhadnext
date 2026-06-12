<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        $posts = Post::all();

        if ($posts->isEmpty()) {
            $this->command->warn("Aucun post trouvé. Veuillez d'abord seeder vos posts.");
            return;
        }

        foreach ($posts as $post) {
            // Create 3 Approved Comments
            for ($i = 1; $i <= 3; $i++) {
                Comment::create([
                    'post_id' => $post->id,
                    'name' => "Lecteur Passionné $i",
                    'body' => "C'est un excellent article sur " . $post->title . ". Très utile pour mon apprentissage !",
                    'is_visible' => true,
                ]);
            }

            // Create 2 Pending Comments (Admin needs to approve these)
            for ($j = 1; $j <= 2; $j++) {
                Comment::create([
                    'post_id' => $post->id,
                    'name' => "Utilisateur Curieux $j",
                    'body' => "Est-ce que vous allez faire une suite sur ce sujet ? J'attend votre retour avec impatience.",
                    'is_visible' => false,
                ]);
            }
        }

        $this->command->info('Commentaires seedés avec succès pour ' . $posts->count() . ' posts.');
    }
}
