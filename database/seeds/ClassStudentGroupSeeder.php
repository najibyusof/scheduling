<?php

use Illuminate\Database\Seeder;
use App\Model\Class_;
use App\Model\ClassStudentGroup;
use App\Model\Group;

class ClassStudentGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        ClassStudentGroup::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        foreach (Class_::orderBy('id')->get() as $class) {
            $groupName = 'GRP-'.$class->classes_code;

            $group = Group::firstOrCreate(
                ['group_name' => $groupName],
                [
                    'faculty_id' => $class->faculty_id,
                    'subject_id' => $class->subject_id,
                    'study_mode_id' => $class->study_mode_id,
                    'group_status_id' => 3,
                    'group_name' => $groupName,
                    'group_description' => 'Student group for '.$class->classes_name,
                    'capacity' => $class->capacity,
                    'campus_id' => $class->campus_id,
                    'role_id' => 3,
                    'user_campus_id' => $class->campus_id,
                    'user_faculty_id' => $class->faculty_id,
                ]
            );

            ClassStudentGroup::create([
                'class_id' => $class->id,
                'group_id' => $group->id,
            ]);
        }
    }
}
