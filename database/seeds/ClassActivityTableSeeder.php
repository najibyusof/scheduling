<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ClassActivityTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('class_activities')->insertOrIgnore([
        	[
	        	'id'=>1,
                'code'=>'C01',
	        	'name'=>'KULIAH',
	        	'description'=>'KULIAH',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>2,
                'code'=>'C02',
	        	'name'=>'TUTORIAL',
	        	'description'=>'TUTORIAL',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
	        	'id'=>3,
                'code'=>'C03',
	        	'name'=>'MAKMAL',
	        	'description'=>'MAKMAL',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
            [
	        	'id'=>4,
                'code'=>'C04',
	        	'name'=>'MAKMAL KOMPUTER',
	        	'description'=>'MAKMAL KOMPUTER',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	]
        ]);
    }
}
