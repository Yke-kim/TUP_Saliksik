<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
Use App\Models\User;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
        public function run(): void
    {
        User::create([
                'first_name' => 'TUP Manila',
                'middle_name' => null,
                'last_name' => 'Admin',
                'sex' => 'Male',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'), // password: 'password'
                'email_verified_at' => now(),
                'campus_id' => 1,
                'user_role' => 'admin',
                'is_user_verified' => true,
                'user_verified_by' => 1,
                'user_verified_at' => now(),
            ]);

        User::create([
            'title' => 'Dr.',
            'first_name' => 'Jhun',
            'middle_name' => null,
            'last_name' => 'Pedraza M',
            'suffix' => 'Jr.',
            'sex' => 'Male',
            'email' => 'jsp.jhun06@gmail.com',
            'campus_id' => 1,
            'college_id' => 6,
            'user_role' => 'faculty',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'is_user_verified' => true,
            'user_verified_by' => 3,
            'user_verified_at' => now(),
        ]);
        
        User::create([
            'first_name' => 'Jeremiah',
            'middle_name' => 'A.',
            'last_name' => 'Enriquez M',
            'sex' => 'Male',
            'email' => 'email1@email.com',
            'campus_id' => 1,
            'college_id' => 6,
            'user_role' => 'coordinator',
            'password' => Hash::make('password'),  
            'email_verified_at' => now(),     
            'is_user_verified' => true,
            'user_verified_by' => 1,
            'user_verified_at' => now(),
        ]);

        User::create([
            'first_name' => 'Maria',
            'middle_name' => 'Cuenca',
            'last_name' => 'Lopez M',
            'sex' => 'Female',
            'email' => 'hehehemike2@gmail.com',
            'campus_id' => 1,
            'college_id' => 6,
            'user_role' => 'faculty',
            'password' => Hash::make('password'),   
            'email_verified_at' => now(),         
            'is_user_verified' => true,
            'user_verified_by' => 3,
            'user_verified_at' => now(),
        ]);

        User::create([
            'first_name' => 'John Michael',
            'middle_name' => null,
            'last_name' => 'Pamen M',
            'sex' => 'Female',
            'email' => 'johnmichael.pamen1@gmail.com',
            'campus_id' => 1,
            'college_id' => 6,
            'user_role' => 'faculty',
            'password' => Hash::make('password'),  
            'email_verified_at' => now(),     
            'is_user_verified' => true,
            'user_verified_by' => 3,
            'user_verified_at' => now(),     
        ]);

        User::create([
            'first_name' => 'Aniken',
            'middle_name' => null,
            'last_name' => 'Angeles M',
            'sex' => 'Female',
            'email' => 'email4@email.com',
            'campus_id' => 1,
            'college_id' => 3,
            'user_role' => 'coordinator',
            'password' => Hash::make('password'),   
            'email_verified_at' => now(),         
            'is_user_verified' => true,
            'user_verified_by' => 1,
            'user_verified_at' => now(),
        ]);

        User::create([
            'title' => 'Dr.',
            'first_name' => 'Mikeky',
            'middle_name' => 'Nolasco',
            'last_name' => 'Monje M',
            'suffix' => 'Sr.',
            'sex' => 'Male',
            'email' => 'email5@email.com',
            'campus_id' => 1,
            'college_id' => 3,
            'user_role' => 'faculty',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'is_user_verified' => true,
            'user_verified_by' => 6,
            'user_verified_at' => now(),
        ]);

        User::create([
            'first_name' => 'Maria',
            'middle_name' => 'Clara',
            'last_name' => 'Santos M',
            'sex' => 'Female',
            'email' => 'email6@email.com',
            'campus_id' => 1,
            'college_id' => 3,
            'user_role' => 'faculty',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        User::create([
            'first_name' => 'Mae',
            'middle_name' => 'Del',
            'last_name' => 'Rosario M',
            'sex' => 'Female',
            'email' => 'email67@email.com',
            'campus_id' => 1,
            'college_id' => 4,
            'user_role' => 'faculty',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        User::create([
            'first_name' => 'Dexter',
            'middle_name' => 'Santos',
            'last_name' => 'Cruz M',
            'sex' => 'Female',
            'email' => 'email678@email.com',
            'campus_id' => 1,
            'college_id' => 5,
            'user_role' => 'faculty',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        User::create([
            'first_name' => 'Ji',
            'middle_name' => 'Eun',
            'last_name' => 'Lee M',
            'sex' => 'Female',
            'email' => 'email567@email.com',
            'campus_id' => 1,
            'college_id' => 2,
            'user_role' => 'faculty',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        User::create([
            'first_name' => 'Ana',
            'middle_name' => Null,
            'last_name' => 'Garcia M',
            'sex' => 'Female',
            'email' => 'email4567@email.com',
            'campus_id' => 1,
            'college_id' => 1,
            'user_role' => 'faculty',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        User::create([
            'first_name' => 'Carlos',
            'middle_name' => 'M.',
            'last_name' => 'Dela Cruz T',
            'sex' => 'Male',
            'email' => 'email7@email.com',
            'campus_id' => 2,
            'college_id' => 8,
            'user_role' => 'coordinator',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        User::create([
            'first_name' => 'Nessa',
            'middle_name' => null,
            'last_name' => 'Reyes T',
            'sex' => 'Female',
            'email' => 'email8@email.com',
            'campus_id' => 2,
            'college_id' => 8,
            'user_role' => 'faculty',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        User::create([
            'first_name' => 'Nestor',
            'middle_name' => null,
            'last_name' => 'Dizon T',
            'suffix' => 'II',
            'sex' => 'Male',
            'email' => 'email9@email.com',
            'campus_id' => 2,
            'college_id' => 9,
            'user_role' => 'coordinator',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'is_user_verified' => true,
            'user_verified_by' => 1,
            'user_verified_at' => now(),
        ]);

        User::create([
            'first_name' => 'Franklin',
            'middle_name' => 'S.',
            'last_name' => 'Lopez T',
            'sex' => 'Male',
            'email' => 'email10@email.com',
            'campus_id' => 2,
            'college_id' => 9,
            'user_role' => 'faculty',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'is_user_verified' => true,
            'user_verified_by' => 11,
            'user_verified_at' => now(),
        ]);

        User::create([
            'first_name' => 'Gerard',
            'middle_name' => 'B.',
            'last_name' => 'Santos T',
            'sex' => 'Male',
            'email' => 'email11@email.com',
            'campus_id' => 2,
            'college_id' => 9,
            'user_role' => 'faculty',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        User::create([
            'first_name' => 'TUP Taguig',
            'middle_name' => null,
            'last_name' => 'Admin',
            'sex' => 'Male',
            'email' => 'admin1@example.com',
            'password' => Hash::make('password'), // password: 'password'
            'email_verified_at' => now(),
            'campus_id' => 2,
            'user_role' => 'admin',
            'is_user_verified' => true,
            'user_verified_by' => 1,
            'user_verified_at' => now(),
        ]);

        User::create([
            'first_name' => 'TUP Cavite',
            'middle_name' => null,
            'last_name' => 'Admin',
            'sex' => 'Male',
            'email' => 'admin2@example.com',
            'password' => Hash::make('password'), // password: 'password'
            'email_verified_at' => now(),
            'campus_id' => 3,
            'user_role' => 'admin',
            'is_user_verified' => true,
            'user_verified_by' => 1,
            'user_verified_at' => now(),
        ]);

        User::create([
            'first_name' => 'TUP Visayas',
            'middle_name' => null,
            'last_name' => 'Admin',
            'sex' => 'Male',
            'email' => 'admin3@example.com',
            'password' => Hash::make('password'), // password: 'password'
            'email_verified_at' => now(),
            'campus_id' => 4,
            'user_role' => 'admin',
            'is_user_verified' => true,
            'user_verified_by' => 1,
            'user_verified_at' => now(),
        ]);
    }
}

