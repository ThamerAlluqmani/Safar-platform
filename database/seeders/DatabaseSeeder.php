<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Activity;
use App\Models\Club;
use App\Models\Comment;
use App\Models\University;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $user = User::factory()->create([
            'name' => 'Thamer Alluqmani'
        ]);
        $university = University::factory()->create([
            'name' => 'Jubail industrial collage'
        ]);
        Activity::factory(10)->create([
            'user_id' => $user->id
        ]);
        Comment::factory(10)->create();
    }
}
