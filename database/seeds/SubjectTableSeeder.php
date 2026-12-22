<?php

use Illuminate\Database\Seeder;
use App\Model\Subject;
use App\Model\SubjectActivity;
use App\Model\SubjectLecturer;
use App\Model\Group;
use App\Model\GroupProgram;
use App\Model\Program;

class SubjectTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        try {
            SubjectLecturer::truncate();
            SubjectActivity::truncate();
            Subject::truncate();
            GroupProgram::truncate();
            Group::truncate();
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }

        for ($a = 0; $a < 100; $a++) {
            Subject::create([
                'faculty_id' => 1,
                'subject_code' => 'C'.$a,
                'subject_name' => 'COURSE_'.$a,
                'subject_description' => 'This is information for COURSE_'.$a,
                'over_recess_hour' => 'N',
                'morning_slot_only' => 'N',
                'afternoon_slot_only' => 'N',
            ]);
        }

        $programIds = Program::where('isActive', 'Y')->pluck('id');

        foreach (Subject::get() as $subject) {
            for ($a = 1; $a < 3; $a++) {
                SubjectActivity::create([
                    'subject_id' => $subject->id,
                    'patern_id' => 2,
                    'study_mode_id' => 1,
                    'activity_id' => $a,
                    'frequency' => rand(2, 3),
                ]);
            }

            $group = Group::create([
                'subject_id' => $subject->id,
                'campus_id' => 2,
                'faculty_id' => 1,
                'role_id' => 3,
                'user_campus_id' => 2,
                'user_faculty_id' => 1,
                'study_mode_id' => 1,
                'group_status_id' => rand(1, 3),
                'group_name' => 'GRP1',
                'group_description' => 'Student Group course '.$subject->subject_name.' group GRP1',
                'capacity' => rand(20, 40),
            ]);

            GroupProgram::create([
                'group_id' => $group->id,
                'program_id' => $programIds->random(),
            ]);
        }
    }
}
