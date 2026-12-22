<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class CountryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('country')->insertOrIgnore([
        	[
	        	'id'=>1,
	        	'country_code'=>'MY',
	        	'country_name'=>'MALAYSIA',
	        	'country_description'=>'MALAYSIA',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        ]);
    }
}
