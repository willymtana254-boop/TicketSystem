<?php
namespace Database\Seeders;
use App\Models\{Department, User};
use App\Services\Helpdesk;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Finance', 'HR', 'Procurement', 'Health', 'Education', 'Lands', 'Legal', 'Transport'] as $n) {
            Department::create(['name' => $n]);
        }
        $make = fn ($name, $email, $role, $dept = null) => User::create([
            'name' => $name, 'email' => $email, 'role' => $role,
            'department_id' => $dept, 'password' => 'password',
        ]);
        $make('Admin', 'admin@example.com', 'admin');
        $make('Staff User', 'staff@example.com', 'staff', 1);
        for ($i = 1; $i <= 40; $i++) {
            $make("Officer $i", "officer$i@example.com", 'officer');
        }
        app(Helpdesk::class)->generateRotation(today(), 4);
    }
}