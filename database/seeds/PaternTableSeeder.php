<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PaternTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('paterns')->insertOrIgnore([
        	[
	        	'id'=>1,
	        	'name'=>'Daily',
	        	'description'=>'Daily',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
        		'id'=>2,
                'name'=>'Weekly',
                'description'=>'Weekly',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
            [
                'id'=>3,
                'name'=>'Fortnightly',
                'description'=>'Fortnightly',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
            [
                'id'=>4,
                'name'=>'Monthly',
                'description'=>'Monthly',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
            [
                'id'=>5,
                'name'=>'Custom',
                'description'=>'Custom',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
        ]);
    }
}
