<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use App\Models\ClassModel;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
       
        
    
        
        $adminRole = Role::create(['name' => 'admin']);
        $studentRole = Role:: create(['name' => 'student']);

        

     
        
        
        $class10A = ClassModel::create([
            'name' => 'Class 10-A',  
            'section' => 'A',
        ]);


                $class10B = ClassModel::create([
                    'name' => 'Class 10-B',  
                    'section' => 'B',
                ]);

        $class9A = ClassModel::create([
            'name' => 'Class 9-A',   
            'section' => 'A',
        ]);

    

       
        // 3. CREATE Admn user
    
        
        
        
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@school.com',
            'password' => Hash::make('admin123'),
            'role_id' => $adminRole->id,
            'status' => 'active',
        ]);

        
        // STUDENT user
        
        
        $students = [
            // clas 10-A Students
            ['STU001', 'John Doe', 'john@student.com', $class10A->id],
            ['STU002', 'Jane Smith', 'jane@student.com', $class10A->id],
            ['STU003', 'Alice Johnson', 'alice@student.com', $class10A->id],
            
            // Class 10-B Students
            ['STU004', 'Mike Wilson', 'mike@student.com', $class10B->id],
            ['STU005', 'Emma Brown', 'emma@student.com', $class10B->id],
            
            // Class 9-A Students
            ['STU006', 'David Lee', 'david@student.com', $class9A->id],
            ['STU007', 'Sarah Davis', 'sarah@student.com', $class9A->id],
            ['STU008', 'Tom Martinez', 'tom@student.com', $class9A->id],
        ];

        foreach ($students as [$studentId, $name, $email, $classId]) {
            User::create([
                'student_id' => $studentId,
                'name' => $name,
                'email' => $email,
                'password' => Hash::make('student123'),
                'class_id' => $classId,
                'role_id' => $studentRole->id,
                'status' => 'active',
            ]);
        }

     
    }
}