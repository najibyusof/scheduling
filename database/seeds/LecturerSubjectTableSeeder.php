<?php

use Illuminate\Database\Seeder;
use App\Model\ClassActivity;
use App\Model\SubjectLecturer;
use App\Model\Subject;
use App\User;

class LecturerSubjectTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $subjects = Subject::orderBy('id')->get();
        $lecturers = User::where('role_id', 5)->where('campus_id', 2)->orderBy('users_id')->get();

        if ($lecturers->isEmpty()) {
            $lecturers = User::where('role_id', 5)->orderBy('users_id')->get();
        }

        $activityIds = ClassActivity::orderBy('id')->pluck('id')->all();

        if ($subjects->isEmpty() || $lecturers->isEmpty() || empty($activityIds)) {
            throw new \RuntimeException('Seed subjects, lecturer users and class activities before running LecturerSubjectTableSeeder.');
        }

        foreach ($subjects as $index => $subject) {
            $lecturer = $lecturers[$index % $lecturers->count()];
            $activityId = $activityIds[$index % count($activityIds)];

            SubjectLecturer::firstOrCreate([
                'subject_id' => $subject->id,
                'lecturer_id' => $lecturer->users_id,
                'class_activity_id' => $activityId,
            ]);
        }
    }
}
