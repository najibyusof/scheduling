<?php

use Illuminate\Database\Seeder;
use App\Model\Class_;
use App\Model\Subject;
use App\Model\SubjectActivity;

class ClassTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach (Subject::get() as $subject) {
            $activityIds = SubjectActivity::where('subject_id', $subject->id)
                ->where('study_mode_id', 1)
                ->orderBy('activity_id')
                ->pluck('activity_id')
                ->all();

            for ($a = 1; $a < 4; $a++) {
                Class_::firstOrCreate(
                    [
                        'classes_code' => 'S'.$subject->subject_code.'C'.$a,
                    ],
                    [
                        'subject_id' => $subject->id,
                        'study_mode_id' => 1,
                        'academicsession_id' => 1,
                        'faculty_id' => $subject->faculty_id,
                        'campus_id' => 2,
                        'classes_name' => 'Class '.$subject->subject_name.'C'.$a,
                        'classes_description' => 'Class S'.$subject->subject_name.'C'.$a,
                        'capacity' => 30,
                        'teaching_learning_id' => $activityIds ? $activityIds[($a - 1) % count($activityIds)] : 1,
                        'frequency' => rand(1, 3),
                    ]
                );
            }
        }
    }
}
