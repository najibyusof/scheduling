<?php

use Illuminate\Database\Seeder;
use App\Model\Class_;
use App\Model\ClassLecturer;
use App\Model\LecturerWeek;
use App\Model\SubjectLecturer;
use App\User;

class ClassLecturerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        ClassLecturer::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $subjectLecturers = SubjectLecturer::orderBy('id')->pluck('lecturer_id', 'subject_id')->all();

        $fallback = User::where('role_id', 5)->where('campus_id', 2)->orderBy('users_id')->value('users_id');
        if (!$fallback) {
            $fallback = User::where('role_id', 5)->orderBy('users_id')->value('users_id');
        }

        $weeksBySession = LecturerWeek::orderBy('id')->get()->groupBy('academic_session_id');

        foreach (Class_::orderBy('id')->get() as $class) {
            $lecturerId = isset($subjectLecturers[$class->subject_id])
                ? $subjectLecturers[$class->subject_id]
                : $fallback;

            if (!$lecturerId) {
                continue;
            }

            $weeks = $weeksBySession->get($class->academicsession_id);

            $classlecturer = new ClassLecturer();
            $classlecturer->users_id = $lecturerId;
            $classlecturer->classes_id = $class->id;
            $classlecturer->start_week = $weeks ? $weeks->first()->id : null;
            $classlecturer->end_week = $weeks ? $weeks->last()->id : null;
            $classlecturer->save();
        }
    }
}
