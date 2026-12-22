<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class TimeslotRecessTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('timeslot_recess')->insertOrIgnore([
        	[
	        	'id'=>1,
	        	'timeslot_id'=>1,
	        	'day_id'=>1,
	        	'start_time'=>'13:00:00',
	        	'end_time'=>'14:00:00',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>2,
	        	'timeslot_id'=>1,
	        	'day_id'=>2,
	        	'start_time'=>'13:00:00',
	        	'end_time'=>'14:00:00',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>3,
	        	'timeslot_id'=>1,
	        	'day_id'=>3,
	        	'start_time'=>'13:00:00',
	        	'end_time'=>'14:00:00',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>4,
	        	'timeslot_id'=>1,
	        	'day_id'=>4,
	        	'start_time'=>'13:00:00',
	        	'end_time'=>'14:00:00',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>5,
	        	'timeslot_id'=>1,
	        	'day_id'=>5,
	        	'start_time'=>'13:00:00',
	        	'end_time'=>'14:00:00',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>6,
	        	'timeslot_id'=>1,
	        	'day_id'=>6,
	        	'start_time'=>'13:00:00',
	        	'end_time'=>'14:00:00',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>7,
	        	'timeslot_id'=>1,
	        	'day_id'=>7,
	        	'start_time'=>'13:00:00',
	        	'end_time'=>'14:00:00',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	]
        ]);
    }
}
