<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class StudyModeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('study_modes')->insertOrIgnore([
        	[
	        	'id'=>1,
	        	'study_mode_code'=>'FT',
	        	'study_mode_name'=>'FULL TIME',
	        	'isActive'=>'Y',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>2,
	        	'study_mode_code'=>'PJJ',
	        	'study_mode_name'=>'PENGAJIAN JARAK JAUH',
	        	'isActive'=>'Y',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>3,
	        	'study_mode_code'=>'EPJJ',
	        	'study_mode_name'=>'FLEXIBLE LEARNING',
	        	'isActive'=>'Y',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>4,
	        	'study_mode_code'=>'PLK',
	        	'study_mode_name'=>'PENGAJIAN LUAR KAMPUS',
	        	'isActive'=>'Y',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>5,
	        	'study_mode_code'=>'PT',
	        	'study_mode_name'=>'PART TIME',
	        	'isActive'=>'Y',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>6,
	        	'study_mode_code'=>'PLK(INED)',
	        	'study_mode_name'=>'PENGAJIAN LUAR KAMPUS (INED)',
	        	'isActive'=>'Y',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	]
        ]);
    }
}
