<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $post = new Post();
        $post->title = 'Nire lehenego Post-a';
        $post->content = 'Hau izango da nire Post-aren edukia';
        $post->save();

         Post::create([
        'title' => 'Nire lehenego Post-a',
        'content' => 'Hau izango da nire Post-aren edukia'
    ]);
    }
}
