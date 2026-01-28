<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Colleges;

class CollegesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Colleges::create([
            'campus_id'    => 1,
            'college_name' => 'College of Architecture and Fine Arts (CAFA)',
        ]);
        Colleges::create([
            'campus_id'    => 1,
            'college_name' => 'College of Industrial Education (CIE)',
        ]);
        Colleges::create([
            'campus_id'    => 1,
            'college_name' => 'College of Industrial Technology (CIT)',
        ]);
        Colleges::create([
            'campus_id'    => 1,
            'college_name' => 'College of Liberal Arts (CLA)'
        ]);
        Colleges::create([
            'campus_id'    => 1,
            'college_name' => 'College of Engineering (COE)'
        ]);
        Colleges::create([
            'campus_id'    => 1,
            'college_name' => 'College of Science (COS)'
        ]);
        Colleges::create([
            'campus_id'    => 1,
            'college_name' => 'Integrated Research and Training Center (IRTC)'
        ]);
        Colleges::create([
            'campus_id'    => 2,
            'college_name' => 'Basic Arts and Sciences Department (BASD)'
        ]);
        Colleges::create([
            'campus_id'    => 2,
            'college_name' => 'Civil and Allied Department (CAAD)'
        ]);
        Colleges::create([
            'campus_id'    => 2,
            'college_name' => 'Electrical and AlliedDepartment (EAAD)'
        ]);
        Colleges::create([
            'campus_id'    => 2,
            'college_name' => 'Mechanical and Allied Department (MAAD)'
        ]);
        Colleges::create([
            'campus_id'    => 3,
            'college_name' => 'Department of Industrial Technology (DIT)'
        ]);
        Colleges::create([
            'campus_id'    => 3,
            'college_name' => 'Department of Industrial Education (DED)'
        ]);
        Colleges::create([
            'campus_id'    => 3,
            'college_name' => 'Department of Engineering (DOE)'
        ]);
        Colleges::create([
            'campus_id'    => 3,
            'college_name' => 'Department of Liberal Arts (DLA)'
        ]);
        Colleges::create([
            'campus_id'    => 3,
            'college_name' => 'Department of Mathematics and Sciences (DMS)'
        ]);
    }
}
