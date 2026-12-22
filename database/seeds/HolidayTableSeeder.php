<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class HolidayTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('holiday')->insertOrIgnore([
        	[
	        	'id'=>1,
	        	'holiday_name'=>'NEW YEAR',
	        	'holiday_description'=>'NEW YEAR',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>2,
	        	'holiday_name'=>'CHINESE NEW YEAR',
	        	'holiday_description'=>'CHINESE NEW YEAR',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>3,
	        	'holiday_name'=>'HARI RAYA AIDILFITRI',
	        	'holiday_description'=>'HARI RAYA AIDILFITRI',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>4,
	        	'holiday_name'=>'HARI RAYA AIDILADHA',
	        	'holiday_description'=>'HARI RAYA AIDILADHA',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>5,
	        	'holiday_name'=>'DEEPAVALI',
	        	'holiday_description'=>'DEEPAVALI',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>6,
	        	'holiday_name'=>'CHRISTMAS',
	        	'holiday_description'=>'CHRISTMAS',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>7,
	        	'holiday_name'=>'THAIPUSAM',
	        	'holiday_description'=>'THAIPUSAM',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>8,
	        	'holiday_name'=>'LABOUR DAY',
	        	'holiday_description'=>'LABOUR DAY',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>9,
	        	'holiday_name'=>'WESAK DAY',
	        	'holiday_description'=>'WESAK DAY',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>10,
	        	'holiday_name'=>'NUZUL AL-QURAN',
	        	'holiday_description'=>'NUZUL AL-QURAN',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>11,
	        	'holiday_name'=>'MERDEKA DAY',
	        	'holiday_description'=>'MERDEKA DAY',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>12,
	        	'holiday_name'=>'AGONG BIRTHDAY',
	        	'holiday_description'=>'AGONG BIRTHDAY',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>13,
	        	'holiday_name'=>'AWAL MUHARRAM',
	        	'holiday_description'=>'AWAL MUHARRAM',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>14,
	        	'holiday_name'=>'MALAYSIA DAY',
	        	'holiday_description'=>'MALAYSIA DAY',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        ]);
    }
}
