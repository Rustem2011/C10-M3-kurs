<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Course;
use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Sistem Yöneticisi',
                'email' => 'amanmyradow@gmail.com',
                'password' => Hash::make('12345678'),
            ]
        );

        Schema::disableForeignKeyConstraints();
        Teacher::truncate();
        Student::truncate();
        Course::truncate();
        Event::truncate();
        Schema::enableForeignKeyConstraints();

        
        Teacher::factory(30)->create();
        Student::factory(500)->create();
        Course::factory(25)->create();
        Event::factory(10)->create();
    }
}