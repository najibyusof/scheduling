<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class StudyPlansTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('study_plans')->insertOrIgnore([
        	[
	        	'id'=>1,
	        	'program_id'=>1,
                'study_plan_code'=>'SP1',
	        	'study_plan_name'=>'STUDY PLAN 1',
	        	'study_plan_description'=>'STUDY PLAN 1',
	        	'isActive'=>'Y',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>2,
	        	'program_id'=>2,
                'study_plan_code'=>'SP2',
	        	'study_plan_name'=>'STUDY PLAN 2',
	        	'study_plan_description'=>'STUDY PLAN 2',
	        	'isActive'=>'Y',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>3,
	        	'program_id'=>3,
                'study_plan_code'=>'SP3',
	        	'study_plan_name'=>'STUDY PLAN 3',
	        	'study_plan_description'=>'STUDY PLAN 3',
	        	'isActive'=>'Y',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	]
        ]);
    }
}
