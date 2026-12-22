<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AcademicSessionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('academic_session')->insertOrIgnore([
        	[
	        	'id'=>1,
	        	'academic_session_name'=>'Academic Session 1',
                'academic_session_code'=>'AS1',
                'academic_session_description'=>'Academic Session 1',
                'academic_session_group_id'=>1,
	        	'start_date'=>'2019-09-01 00:00:00',
	        	'end_date'=>'2019-12-01 00:00:00',
	        	'isActive'=>'Y',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>2,
	        	'academic_session_name'=>'Academic Session 2',
                'academic_session_code'=>'AS2',
                'academic_session_description'=>'Academic Session 2',
                'academic_session_group_id'=>1,
	        	'start_date'=>'2020-01-01 00:00:00',
	        	'end_date'=>'2020-03-01 00:00:00',
	        	'isActive'=>'Y',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	]
        ]);
    }
}
