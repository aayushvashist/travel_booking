<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UsersSeeder extends Seeder {
    public function run(){
        $admin = User::create([
            'name'=>'Admin User',
            'email'=>'admin@demo.com',
            'password'=>Hash::make('password'),
        ]);
        $admin->assignRole('admin');

        $user = User::create([
            'name'=>'Demo User',
            'email'=>'user@demo.com',
            'password'=>Hash::make('password'),
        ]);
        $user->assignRole('user');
    }
}
