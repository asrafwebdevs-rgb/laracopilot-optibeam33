<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name'=>'Super Administrator','email'=>'superadmin@admin.com','password'=>Hash::make('superadmin123'),'role'=>'superadmin','is_active'=>true,'phone'=>'+1-555-0001','bio'=>'Platform super administrator.']);

        foreach ([
            ['name'=>'Alice Johnson', 'email'=>'alice@admin.com', 'phone'=>'+1-555-0101'],
            ['name'=>'Bob Martinez',  'email'=>'bob@admin.com',   'phone'=>'+1-555-0102'],
            ['name'=>'Carol Williams','email'=>'carol@admin.com', 'phone'=>'+1-555-0103'],
            ['name'=>'David Thompson','email'=>'david@admin.com', 'phone'=>'+1-555-0104'],
            ['name'=>'Eva Rodriguez', 'email'=>'eva@admin.com',   'phone'=>'+1-555-0105'],
        ] as $admin) {
            User::create(['name'=>$admin['name'],'email'=>$admin['email'],'password'=>Hash::make('admin123'),'role'=>'admin','is_active'=>true,'phone'=>$admin['phone'],'bio'=>'Platform administrator.']);
        }

        foreach ([
            ['name'=>'Frank Wilson',   'email'=>'frank@user.com'],
            ['name'=>'Grace Lee',      'email'=>'grace@user.com'],
            ['name'=>'Henry Brown',    'email'=>'henry@user.com'],
            ['name'=>'Isla Davis',     'email'=>'isla@user.com'],
            ['name'=>'James Garcia',   'email'=>'james@user.com'],
            ['name'=>'Karen Anderson', 'email'=>'karen@user.com'],
            ['name'=>'Leo Jackson',    'email'=>'leo@user.com'],
            ['name'=>'Mia White',      'email'=>'mia@user.com'],
            ['name'=>'Nathan Harris',  'email'=>'nathan@user.com'],
            ['name'=>'Olivia Martin',  'email'=>'olivia@user.com'],
            ['name'=>'Peter Clark',    'email'=>'peter@user.com'],
            ['name'=>'Quinn Lewis',    'email'=>'quinn@user.com'],
            ['name'=>'Rachel Walker',  'email'=>'rachel@user.com'],
            ['name'=>'Sam Hall',       'email'=>'sam@user.com'],
            ['name'=>'Tina Allen',     'email'=>'tina@user.com'],
        ] as $user) {
            User::create(['name'=>$user['name'],'email'=>$user['email'],'password'=>Hash::make('user123'),'role'=>'user','is_active'=>rand(0,4)>0,'phone'=>'+1-555-'.rand(1000,9999),'bio'=>'General user.']);
        }

        $this->call([ListingSeeder::class, StudentSeeder::class, TeacherSeeder::class]);
    }
}