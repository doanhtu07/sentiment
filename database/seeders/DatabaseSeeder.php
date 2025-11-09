<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\User;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * @throws FileNotFoundException
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('1'),
        ]);

        $brand = Brand::create([
            'name' => 'T-Mobile',
            'keywords' => ['t-mobile', 'tmobile', 't mobile'],
        ]);
        
        // Seed Posts table
        $this->call(PostSeeder::class, parameters: [
            'brand' => $brand,
        ]);

        $sqlPath = database_path('reddit.sql');
        DB::unprepared(File::get($sqlPath));

        Artisan::call('app:metric:calculate:day');
    }
}
