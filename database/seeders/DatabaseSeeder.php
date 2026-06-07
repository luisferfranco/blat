<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
  use WithoutModelEvents;

  /**
   * Seed the application's database.
   */
  public function run(): void
  {
    User::factory()->create([
      'name' => 'Luis Fernando Franco',
      'email' => 'luisferfranco@gmail.com',
    ]);

    User::factory()->create([
      'name' => 'Luis Franco (Fertinal)',
      'email' => 'luisfranco@fertinal.com.mx',
      'password' => str()->random(16),
    ]);
  }
}
