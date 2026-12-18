<?php

use Illuminate\Database\Seeder;
use App\User;
use App\Model\Class_;
use App\Model\Subject;
use App\Model\SubjectLecturer;
use Carbon\Carbon;

class ClassTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	foreach (Subject::get() as $subject){
    		// $lecturers = SubjectLecturer::where('subject_id','=',$subject->id)->select('lecturer_id')->inRandomOrder()->get();
			for ($a=1;$a<4;$a++){
	    		$class = Class_::create([
	    			'subject_id'=>$subject->id,
	    			'study_mode_id'=>1,
	                'academicsession_id'=>1,
		        	'classes_name'=>'Class '.$subject->subject_name.'C'.$a,
		        	'classes_code'=>'S'.$subject->subject_code.'C'.$a,
		        	'classes_description'=>'Class S'.$subject->subject_name.'C'.$a,
		        	'capacity'=>30,
		        	'teaching_learning_id'=>rand(1,10),
		        	'frequency'=>rand(1,3)
	    		]);
			}
		}
    }
}
