<?php

use Illuminate\Database\Seeder;
use App\Model\Subject;
use App\Model\SubjectActivity;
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
        $subjects = [];

        for ($a = 0; $a < 100; $a++) {
            $subjects[] = Subject::updateOrCreate(
                [
                    'subject_code' => 'C'.$a,
                ],
                [
                    'faculty_id' => 1,
                    'subject_name' => 'COURSE_'.$a,
                    'subject_description' => 'This is information for COURSE_'.$a,
                    'over_recess_hour' => 'N',
                    'morning_slot_only' => 'N',
                    'afternoon_slot_only' => 'N',
                ]
            );
        }

        $programIds = Program::where('isActive', 'Y')->pluck('id');

        foreach ($subjects as $subject) {
            for ($a = 1; $a < 3; $a++) {
                SubjectActivity::firstOrCreate(
                    [
                        'subject_id' => $subject->id,
                        'patern_id' => 2,
                        'study_mode_id' => 1,
                        'activity_id' => $a,
                    ],
                    [
                        'frequency' => rand(2, 3),
                    ]
                );
            }

            $group = Group::firstOrCreate(
                [
                    'subject_id' => $subject->id,
                    'group_name' => 'GRP1',
                ],
                [
                    'campus_id' => 2,
                    'faculty_id' => 1,
                    'role_id' => 3,
                    'user_campus_id' => 2,
                    'user_faculty_id' => 1,
                    'study_mode_id' => 1,
                    'group_status_id' => rand(1, 3),
                    'group_description' => 'Student Group course '.$subject->subject_name.' group GRP1',
                    'capacity' => rand(20, 40),
                ]
            );

            if ($programIds->isNotEmpty() && !GroupProgram::where('group_id', $group->id)->exists()) {
                GroupProgram::create([
                    'group_id' => $group->id,
                    'program_id' => $programIds->random(),
                ]);
            }
        }
    }
}
