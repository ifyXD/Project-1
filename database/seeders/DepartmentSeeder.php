<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create parent departments (Colleges)
        $collegeEng = Department::create([
            'department_code' => 'COE-001',
            'code' => 'COE',
            'department_name' => 'College of Engineering',
            'department_type' => 'College',
            'department_head' => 'Dr. Ahmed Hassan',
            'email' => 'coe@university.edu',
            'contact_number' => '+1-234-567-8900',
            'location' => 'Engineering Building',
        ]);

        $collegeArts = Department::create([
            'department_code' => 'CLA-001',
            'code' => 'CLA',
            'department_name' => 'College of Arts & Humanities',
            'department_type' => 'College',
            'department_head' => 'Dr. Sarah Khan',
            'email' => 'carts@university.edu',
            'contact_number' => '+1-234-567-8901',
            'location' => 'Arts Building',
        ]);

        $collegeAgri = Department::create([
            'department_code' => 'CAG-001',
            'code' => 'CAG',
            'department_name' => 'College of Agriculture',
            'department_type' => 'College',
            'department_head' => 'Dr. Michael Smith',
            'email' => 'agri@university.edu',
            'contact_number' => '+1-234-567-8902',
            'location' => 'Agriculture Complex',
        ]);

        // Create sub-departments under College of Engineering
        Department::create([
            'department_code' => 'CS-001',
            'code' => 'CS',
            'department_name' => 'Computer Science & Engineering',
            'department_type' => 'Department',
            'department_head' => 'Dr. Emily Carter',
            'email' => 'cs@university.edu',
            'contact_number' => '+1-234-567-8903',
            'location' => 'Engineering Building, Block A',
            'parent_id' => $collegeEng->id,
        ]);

        Department::create([
            'department_code' => 'ENG-001',
            'code' => 'ENG',
            'department_name' => 'English Language & Literature',
            'department_type' => 'Department',
            'department_head' => 'Dr. James Wilson',
            'email' => 'eng@university.edu',
            'contact_number' => '+1-234-567-8904',
            'location' => 'Arts Building, Block B',
            'parent_id' => $collegeArts->id,
        ]);

        Department::create([
            'department_code' => 'AGM-001',
            'code' => 'AGM',
            'department_name' => 'Agriculture Management',
            'department_type' => 'Department',
            'department_head' => 'Dr. Lisa Brown',
            'email' => 'agm@university.edu',
            'contact_number' => '+1-234-567-8905',
            'location' => 'Agriculture Building',
            'parent_id' => $collegeAgri->id,
        ]);

        // Create offices (administrative)
        Department::create([
            'department_code' => 'ADM-001',
            'code' => 'ADM',
            'department_name' => 'Administration Office',
            'department_type' => 'Office',
            'department_head' => 'Ms. Jennifer Lee',
            'email' => 'admin@university.edu',
            'contact_number' => '+1-234-567-8906',
            'location' => 'Main Campus, Admin Building',
        ]);

        Department::create([
            'department_code' => 'HRS-001',
            'code' => 'HRS',
            'department_name' => 'Human Resources',
            'department_type' => 'Office',
            'department_head' => 'Mr. Robert Davis',
            'email' => 'hr@university.edu',
            'contact_number' => '+1-234-567-8907',
            'location' => 'Human Resources Office',
        ]);
    }
}
