<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Model\LecturerConfig;
use App\Model\LecturerConfigActivity;

class LectureConfigActivityTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	foreach (LecturerConfig::get() as $activity){
    		for ($a=1;$a<4;$a++){
	    		$lca = LecturerConfigActivity::firstOrCreate(
		        	[
			        	'lecturer_configs_id'=> $activity->lecturer_configs_id,
			        	'class_activity_id'=>$a,
		        	]
		        );
    		}
    	}

    }
}
