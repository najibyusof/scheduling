<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class StatusTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('status')->insertOrIgnore([
        	[
	        	'id'=>1,
                'status_code'=>'D',
	        	'status_name'=>'Draft',
	        	'status_description'=>'draft',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	],
        	[
        		'id'=>2,
                'status_code'=>'F',
        		'status_name'=>'Final Approval',
	        	'status_description'=>'final approval',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	]
        ]);
    }
}
