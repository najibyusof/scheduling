<?php

use Illuminate\Database\Seeder;
use App\Model\Subject;
use App\Model\SubjectLecturer;
use App\User;

class SubjectLecturerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach (Subject::get() as $subject){
        	$lecturer = User::select('users_id')->whereNotIn('username',['dev','admin'])->inRandomOrder()->get();
        	$sl = SubjectLecturer::create([
        		'subject_id' => $subject->id,
        		'lecturer_id' => $lecturer[0]->users_id,
        		'class_activity_id' => rand(1,3)
        	]);
        }
    }
}
