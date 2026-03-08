<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/*
|--------------------------------------------------------------------------
| DatabaseSeeder — run with: php artisan db:seed
|--------------------------------------------------------------------------
| This project uses session-based admin auth — no users table seeding needed.
| Add sample courses/staff here if you want demo data.
|--------------------------------------------------------------------------
*/

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Sample courses
        \App\Models\Course::insert([
            ['name' => 'Full Stack Web Development', 'duration' => '6 Months', 'fee' => 8000.00, 'description' => 'HTML, CSS, JS, Laravel, MySQL', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Python & Data Science',      'duration' => '4 Months', 'fee' => 6000.00, 'description' => 'Python, Pandas, ML basics',     'created_at' => now(), 'updated_at' => now()],
            ['name' => 'UI/UX Design',               'duration' => '3 Months', 'fee' => 5000.00, 'description' => 'Figma, Adobe XD, Prototyping',  'created_at' => now(), 'updated_at' => now()],
        ]);

        // Sample staff
        \App\Models\Staff::insert([
            ['name' => 'Ravi Kumar',   'email' => 'ravi@edupay.com',   'phone' => '9876543210', 'subject' => 'Web Development', 'salary' => 35000, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Priya Sharma', 'email' => 'priya@edupay.com',  'phone' => '9876543211', 'subject' => 'Data Science',    'salary' => 40000, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Anand Raj',    'email' => 'anand@edupay.com',  'phone' => '9876543212', 'subject' => 'UI/UX Design',    'salary' => 30000, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
