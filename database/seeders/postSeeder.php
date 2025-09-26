<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class postSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('post_items')->insert([
            [
                'address' => '123 Main St',
                'title' => 'First Post',
                'content' => 'This is the content of the first post.',
            ],
            [
                'address' => '456 Elm St',
                'title' => 'Second Post',
                'content' => 'This is the content of the second post.',
            ],
            [
                'address' => '789 Oak St',
                'title' => 'Third Post',
                'content' => 'This is the content of the third post.',
            ],
            [
                'address' => '101 Pine St',
                'title' => 'Fourth Post',
                'content' => 'This is the content of the fourth post.',
            ]
        ]);

    }
}
