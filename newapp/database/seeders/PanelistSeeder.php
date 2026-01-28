<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Panelists;

class PanelistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Panelists::create([
            'first_name' => 'TUPM Research',
            'middle_name' => null,
            'last_name' => 'Panel1',
            'username' => 'NPANEL12024',
            'password' => 'password',
            'active' => true,
            'campus_id' => 1,
            'created_by' => 1,
            'created_at' => '2024-01-15 08:00:00',
            'updated_at' => '2024-01-15 08:00:00',
        ]);

        Panelists::create([
            'first_name' => 'TUPM Research',
            'middle_name' => null,
            'last_name' => 'Panel11',
            'username' => 'NPANEL112025',
            'password' => 'password',
            'active' => true,
            'campus_id' => 1,
            'created_by' => 1,
        ]);

        Panelists::create([
            'first_name' => 'TUPM Research',
            'middle_name' => null,
            'last_name' => 'Panel111',
            'username' => 'NPANEL1112025',
            'password' => 'password',
            'active' => true,
            'campus_id' => 1,
            'created_by' => 1,
        ]);

        Panelists::create([
            'first_name' => 'TUPM Research',
            'middle_name' => null,
            'last_name' => 'Panel2',
            'username' => 'NPANEL22024',
            'password' => 'password',
            'active' => true,
            'campus_id' => 1,
            'created_by' => 1,
            'created_at' => '2024-01-15 08:00:00',
            'updated_at' => '2024-01-15 08:00:00',
        ]);

        Panelists::create([
            'first_name' => 'TUPM Research',
            'middle_name' => null,
            'last_name' => 'Panel22',
            'username' => 'NPANEL222025',
            'password' => 'password',
            'active' => true,
            'campus_id' => 1,
            'created_by' => 1,
        ]);

        Panelists::create([
            'first_name' => 'TUPM Research',
            'middle_name' => null,
            'last_name' => 'Panel3',
            'username' => 'NPANEL32025',
            'password' => 'password',
            'active' => true,
            'campus_id' => 1,
            'created_by' => 1,
        ]);

        Panelists::create([
            'first_name' => 'TUPM Research',
            'middle_name' => null,
            'last_name' => 'Panel4',
            'username' => 'NPANEL42025',
            'password' => 'password',
            'active' => true,
            'campus_id' => 1,
            'created_by' => 1,
        ]);

        Panelists::create([
            'first_name' => 'TUPM Research',
            'middle_name' => null,
            'last_name' => 'Panel5',
            'username' => 'NPANEL52025',
            'password' => 'password',
            'active' => false,
            'campus_id' => 1,
            'created_by' => 1,
        ]);

        Panelists::create([
            'first_name' => 'TUPT Research',
            'middle_name' => null,
            'last_name' => 'Panel6',
            'username' => 'NPANEL62025',
            'password' => 'password',
            'active' => true,
            'campus_id' => 2,
            'created_by' => 1,
        ]);

        Panelists::create([
            'first_name' => 'TUPT Research',
            'middle_name' => null,
            'last_name' => 'Panel66',
            'username' => 'NPANEL662025',
            'password' => 'password',
            'active' => true,
            'campus_id' => 2,
            'created_by' => 1,
        ]);

        Panelists::create([
            'first_name' => 'TUPT Research',
            'middle_name' => null,
            'last_name' => 'Panel567',
            'username' => 'NPANEL5672025',
            'password' => 'password',
            'active' => true,
            'campus_id' => 2,
            'created_by' => 1,
        ]);

        Panelists::create([
            'first_name' => 'TUPT Research',
            'middle_name' => null,
            'last_name' => 'Panel7',
            'username' => 'NPANEL72025',
            'password' => 'password',
            'active' => true,
            'campus_id' => 2,
            'created_by' => 1,
        ]);

        Panelists::create([
            'first_name' => 'TUPT Research',
            'middle_name' => null,
            'last_name' => 'Panel77',
            'username' => 'NPANEL772025',
            'password' => 'password',
            'active' => true,
            'campus_id' => 2,
            'created_by' => 1,
        ]);

        Panelists::create([
            'first_name' => 'TUPT Research',
            'middle_name' => null,
            'last_name' => 'Panel8',
            'username' => 'NPANEL82025',
            'password' => 'password',
            'active' => true,
            'campus_id' => 2,
            'created_by' => 1,
        ]);

        Panelists::create([
            'first_name' => 'TUPT Research',
            'middle_name' => null,
            'last_name' => 'Panel9',
            'username' => 'NPANEL92025',
            'password' => 'password',
            'active' => false,
            'campus_id' => 2,
            'created_by' => 1,
        ]);

        Panelists::create([
            'first_name' => 'TUPT Research',
            'middle_name' => null,
            'last_name' => 'Panel10',
            'username' => 'NPANEL102025',
            'password' => 'password',
            'active' => true,
            'campus_id' => 2,
            'created_by' => 1,
        ]);
    }
}
