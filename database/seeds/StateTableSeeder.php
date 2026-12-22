<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class StateTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('state')->insertOrIgnore([
        	[
	        	'id'=>1,
	        	'state_code'=>'JHR',
	        	'state_name'=>'JOHOR',
	        	'state_description'=>'JOHOR',
	        	'country_id'=>1,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>2,
	        	'state_code'=>'KDH',
	        	'state_name'=>'KEDAH',
	        	'state_description'=>'KEDAH',
	        	'country_id'=>1,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>3,
	        	'state_code'=>'KTN',
	        	'state_name'=>'KELANTAN',
	        	'state_description'=>'KELANTAN',
	        	'country_id'=>1,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>4,
	        	'state_code'=>'KUL',
	        	'state_name'=>'WP KUALA LUMPUR',
	        	'state_description'=>'KUALA LUMPUR',
	        	'country_id'=>1,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>5,
	        	'state_code'=>'LBN',
	        	'state_name'=>'WP LABUAN',
	        	'state_description'=>'LABUAN',
	        	'country_id'=>1,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>6,
	        	'state_code'=>'MLK',
	        	'state_name'=>'MELAKA',
	        	'state_description'=>'MELAKA',
	        	'country_id'=>1,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>7,
	        	'state_code'=>'NSN',
	        	'state_name'=>'NEGERI SEMBILAN',
	        	'state_description'=>'NEGERI SEMBILAN',
	        	'country_id'=>1,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>8,
	        	'state_code'=>'PHG',
	        	'state_name'=>'PAHANG',
	        	'state_description'=>'PAHANG',
	        	'country_id'=>1,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>9,
	        	'state_code'=>'PNG',
	        	'state_name'=>'PULAU PINANG',
	        	'state_description'=>'PULAU PINANG',
	        	'country_id'=>1,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>10,
	        	'state_code'=>'PRK',
	        	'state_name'=>'PERAK',
	        	'state_description'=>'PERAK',
	        	'country_id'=>1,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>11,
	        	'state_code'=>'PLS',
	        	'state_name'=>'PERLIS',
	        	'state_description'=>'PERLIS',
	        	'country_id'=>1,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>12,
	        	'state_code'=>'PJY',
	        	'state_name'=>'WP PUTRAJAYA',
	        	'state_description'=>'PUTRAJAYA',
	        	'country_id'=>1,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>13,
	        	'state_code'=>'SBH',
	        	'state_name'=>'SABAH',
	        	'state_description'=>'SABAH',
	        	'country_id'=>1,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>14,
	        	'state_code'=>'SWK',
	        	'state_name'=>'SARAWAK',
	        	'state_description'=>'SARAWAK',
	        	'country_id'=>1,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>15,
	        	'state_code'=>'SGR',
	        	'state_name'=>'SELANGOR',
	        	'state_description'=>'SELANGOR',
	        	'country_id'=>1,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>16,
	        	'state_code'=>'TRG',
	        	'state_name'=>'TERENGGANU',
	        	'state_description'=>'TERENGGANU',
	        	'country_id'=>1,
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        ]);
    }
}
