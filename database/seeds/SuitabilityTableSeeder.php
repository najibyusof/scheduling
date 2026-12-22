<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class SuitabilityTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('suitability')->insertOrIgnore([
        	[
	        	'id'=>1,
	        	'name'=>'KULIAH',
	        	'description'=>'KULIAH',
	        	'isActive'=>'Y',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>2,
                'isActive'=>'Y',
	        	'name'=>'TUTORIAL',
	        	'description'=>'TUTORIAL',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>3,
                'isActive'=>'Y',
	        	'name'=>'MAKMAL',
	        	'description'=>'MAKMAL',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
            [
                'id'=>4,
                'isActive'=>'Y',
                'name'=>'EXAMINATION',
                'description'=>'EXAMINATION',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ]
        ]);
    }
}
