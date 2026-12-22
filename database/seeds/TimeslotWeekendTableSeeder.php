<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class TimeslotWeekendTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('timeslot_weekends')->insertOrIgnore([
        	[
	        	'id'=>1,
	        	'timeslot_id'=>1,
	        	'weekend_id'=>6,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>2,
	        	'timeslot_id'=>1,
	        	'weekend_id'=>7,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	]
        ]);
    }
}
