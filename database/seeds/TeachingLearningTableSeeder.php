<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class TeachingLearningTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');

        DB::table('teaching_learnings')->insertOrIgnore([
	        [
	        	'id'=>1,
	        	'name'=>'KULIAH 30M',
	        	'description'=>'KULIAH 30M',
	        	'class_activity_id'=>1,
	        	'slot_duration'=>30,
	        	'slot_require'=>1,
	        	'isActive'=>'Y',
	        	'created_at' => $now,
                'updated_at' => $now,
        	],
        	[
	        	'id'=>2,
	        	'name'=>'KULIAH 60M',
	        	'description'=>'KULIAH 60M',
	        	'class_activity_id'=>1,
	        	'slot_duration'=>60,
	        	'slot_require'=>2,
	        	'isActive'=>'Y',
	        	'created_at' => $now,
                'updated_at' => $now,
        	],
        	[
	        	'id'=>3,
	        	'name'=>'KULIAH 90M',
	        	'description'=>'KULIAH 90M',
	        	'class_activity_id'=>1,
	        	'slot_duration'=>90,
	        	'slot_require'=>3,
	        	'isActive'=>'Y',
	        	'created_at' => $now,
                'updated_at' => $now,
        	],
        	[
	        	'id'=>4,
	        	'name'=>'KULIAH 120M',
	        	'description'=>'KULIAH 120M',
	        	'class_activity_id'=>1,
	        	'slot_duration'=>120,
	        	'slot_require'=>4,
	        	'isActive'=>'Y',
	        	'created_at' => $now,
                'updated_at' => $now,
        	],
        	[
	        	'id'=>5,
	        	'name'=>'KULIAH 150M',
	        	'description'=>'KULIAH 150M',
	        	'class_activity_id'=>1,
	        	'slot_duration'=>150,
	        	'slot_require'=>5,
	        	'isActive'=>'Y',
	        	'created_at' => $now,
                'updated_at' => $now,
        	],
        	[
	        	'id'=>6,
	        	'name'=>'KULIAH 180M',
	        	'description'=>'KULIAH 180M',
	        	'class_activity_id'=>1,
	        	'slot_duration'=>180,
	        	'slot_require'=>6,
	        	'isActive'=>'Y',
	        	'created_at' => $now,
                'updated_at' => $now,
        	],
        	[
	        	'id'=>7,
	        	'name'=>'TUTORIAL 30M',
	        	'description'=>'TUTORIAL 30M',
	        	'class_activity_id'=>2,
	        	'slot_duration'=>30,
	        	'slot_require'=>1,
	        	'isActive'=>'Y',
	        	'created_at' => $now,
                'updated_at' => $now,
        	],
        	[
	        	'id'=>8,
	        	'name'=>'TUTORIAL 60M',
	        	'description'=>'TUTORIAL 60M',
	        	'class_activity_id'=>2,
	        	'slot_duration'=>60,
	        	'slot_require'=>2,
	        	'isActive'=>'Y',
	        	'created_at' => $now,
                'updated_at' => $now,
        	],
        	[
	        	'id'=>9,
	        	'name'=>'TUTORIAL 90M',
	        	'description'=>'TUTORIAL 90M',
	        	'class_activity_id'=>2,
	        	'slot_duration'=>90,
	        	'slot_require'=>3,
	        	'isActive'=>'Y',
	        	'created_at' => $now,
                'updated_at' => $now,
        	],
        	[
	        	'id'=>10,
	        	'name'=>'TUTORIAL 120M',
	        	'description'=>'TUTORIAL 120M',
	        	'class_activity_id'=>2,
	        	'slot_duration'=>120,
	        	'slot_require'=>4,
	        	'isActive'=>'Y',
	        	'created_at' => $now,
                'updated_at' => $now,
        	]
        ]);
    }
}
