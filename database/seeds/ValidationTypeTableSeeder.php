<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Model\ValidationType;

class ValidationTypeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
		$dbs = ValidationType::all();
		foreach($dbs as $db){
			$db->delete();
		}		

        DB::table('validation_types')->insert([
        	[
	        	'id'=>1,
	        	'name'=>'isExceedLectureHour',
	        	'description'=>'Checking whether lecturers maximum weekly teaching hour exceeded or not',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                	'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>2,
	        	'name'=>'isExceedLectureHour',
	        	'description'=>'Checking whether lecturers maximum daily teaching hour exceeded or not',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                	'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>3,
	        	'name'=>'isWeekend',
	        	'description'=>'Checking weekend slot',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                	'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>4,
	        	'name'=>'sameDayExist',
	        	'description'=>'Checking whether same subject, group and class activity exist for selected day and timeslot ',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                	'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>5,
	        	'name'=>'recessTime',
	        	'description'=>'Checking recess slot',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                	'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>6,
	        	'name'=>'combineSubject',
	        	'description'=>'Checking any conflict on combination of subject',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                	'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>7,
	        	'name'=>'isbacktoback',
	        	'description'=>'Checking whether lecturer accept back to back classes',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                	'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>8,
	        	'name'=>'classExist',
	        	'description'=>'Checking whether class exist for selected day, timeslot and space',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                	'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>9,
	        	'name'=>'lecturerExist',
	        	'description'=>'Checking whether same lecturer exist for selected day, timeslot and space',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                	'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>10,
	        	'name'=>'groupExist',
	        	'description'=>'Checking whether same subject group exist for selected day, timeslot and space',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                	'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
			],
			[
	        	'id'=>11,
	        	'name'=>'checkProgram',
	        	'description'=>'Checking whether same program exist for selected day and timeslot',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                	'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
			[
	        	'id'=>12,
	        	'name'=>'checkStudentGroup',
	        	'description'=>'Checking whether same student group exist for selected day and timeslot',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                	'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
			],
			[
	        	'id'=>13,
	        	'name'=>'checkClassActivity',
	        	'description'=>'Checking whether same student group exist for selected day and timeslot',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                	'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
			],
			[
	        	'id'=>14,
	        	'name'=>'isbacktobacklecturernotsamezone',
	        	'description'=>'Checking whether slot are back to back within the same zone for lecturer',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                	'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
			[
	        	'id'=>15,
	        	'name'=>'isbacktobackstudentgroupnotsamezone',
	        	'description'=>'Checking whether slot are back to back within the same zone for student group',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                	'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	]
        ]);
    }
}
