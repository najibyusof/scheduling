<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class CalendarDayTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('calendar_day')->insertOrIgnore([
        	[
	        	'id'=>1,
	        	'name'=>'MONDAY',
	        	'description'=>'MONDAY',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
        		'id'=>2,
                'name'=>'TUESDAY',
                'description'=>'TUESDAY',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
            [
                'id'=>3,
                'name'=>'WEDNESDAY',
                'description'=>'WEDNESDAY',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
            [
                'id'=>4,
                'name'=>'THURSDAY',
                'description'=>'THURSDAY',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
            [
                'id'=>5,
                'name'=>'FRIDAY',
                'description'=>'FRIDAY',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
            [
                'id'=>6,
                'name'=>'SATURDAY',
                'description'=>'SATURDAY',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
            [
                'id'=>7,
                'name'=>'SUNDAY',
                'description'=>'SUNDAY',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ]
        ]);
    }
}
