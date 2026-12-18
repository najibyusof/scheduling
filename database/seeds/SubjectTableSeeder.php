<?php

use Illuminate\Database\Seeder;
use App\Model\Subject;
use App\Model\SubjectActivity;
use App\Model\SubjectLecturer;
use App\Model\Group;
use App\Model\GroupProgram;
use App\Model\Program;
use App\User;
use Carbon\Carbon;

class SubjectTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	// $str = "1,SHM092,FOUNDATION CHEMISTRY 1,FOUNDATION CHEMISTRY 1|1,TSL014,FUNDAMENTALS OF ACADEMIC READING,FUNDAMENTALS OF ACADEMIC READING|1,CSC098,FOUNDATION COMPUTING I,FOUNDATION COMPUTING I|1,LAW012,INTRODUCTION TO LAW I,INTRODUCTION TO LAW I|1,BIO091,FOUNDATION BIOLOGY I,FOUNDATION BIOLOGY I|1,CTU061,INTRODUCTION TO AL-QURAN,INTRODUCTION TO AL-QURAN";

        SubjectLecturer::truncate();
        SubjectActivity::truncate();
        Subject::truncate();

        GroupProgram::truncate();
        Group::truncate();
        
        // $arr = explode("|",$str);
        // for ($a=0;$a<count($arr);$a++){
        //     $arr1 = explode(",",$arr[$a]);
        //     $obj = Subject::create(
        //         [
        //             'faculty_id'=>$arr1[0],	        	
	    //             'subject_code'=>$arr1[1],
		//         	'subject_name'=>$arr1[2],
		//         	'subject_description'=>$arr1[3],
		//         	'facetoface'=>30,
		//         	'nonfacetoface'=>10,
		//         	'over_recess_hour'=>'N',
		//         	'morning_slot_only'=>'N',
		//         	'afternoon_slot_only'=>'N'
        //         ]
        //     );
        // }           
        
        for ($a=0;$a<100;$a++){
            $obj = Subject::create(
                [
                    'faculty_id'=>1,	        	
	                'subject_code'=>'C'.$a,
		        	'subject_name'=>'COURSE_'.$a,
		        	'subject_description'=>'This is information for COURSE_'.$a,
		        	'over_recess_hour'=>'N',
		        	'morning_slot_only'=>'N',
		        	'afternoon_slot_only'=>'N'
                ]
            );
        }
        
        foreach (Subject::get() as $subject){
        	$lecturer = User::select('users_id')->where('role_id',6)->where('campus_id',2)->whereNotNull('campus_id')->whereNotNull('role_id')->inRandomOrder()->get();
        	$sl = SubjectLecturer::create([
        		'subject_id' => $subject->id,
        		'lecturer_id' => $lecturer[0]->users_id,
        		'class_activity_id' => rand(1,2)
            ]);
            
            for ($a=1;$a<3;$a++){
                $sa = SubjectActivity::create([
                    'subject_id' => $subject->id,
                    'patern_id' => 2,
                    'study_mode_id' => 1,
                    'activity_id' => $a,
                    'frequency' => rand(2,3)
                ]);
            }

            $b=1;
            $group = Group::create([
                'subject_id' => $subject->id,
                'campus_id' => 2,
                'faculty_id' => 1,
                'role_id' => 3,
                'user_campus_id' => 2,
                'user_faculty_id' => 1,
                'study_mode_id' => 1,
                'group_status_id' => rand(1,3),
                'group_name' => 'GRP'.$b,
                'group_description' => 'Student Group course '.$subject->subject_name.' group GRP'.$b,
                'capacity' => rand(20,40)
            ]);
            $b+=1;

            $program = Program::where('isActive','Y')->inRandomOrder()->get();
            $gp = GroupProgram::create([
                'group_id' => $group->id,
                'program_id' => $program[0]->id
            ]);
        }
    }
}
