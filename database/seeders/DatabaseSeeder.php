<?php

namespace Database\Seeders;

use App\Models\Tweet;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         User::factory()->create(
             [
                 'email' => 'mahmud@gmail.com',
                 'name' => 'Mahmud',
             ]
         );

         User::factory(10)
             ->sequence(fn ($sequence) => ['name' => 'Person' . $sequence->index + 2])->create();

         foreach (range(1, 10) as $index) {
             $user = User::find($index);
             $user->follows()->attach(User::inRandomOrder()->take(3)->pluck('id'));
         }

       Tweet::factory(40)->create();
    }
}
