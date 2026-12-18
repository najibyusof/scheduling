<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DeparmentTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('departments')->insert([
        	[
        		'id' => 1,
        		'code' => 'HEA',
        		'name' => 'HAL EHWAL AKADEMIK',
        		'description' => 'HAL EHWAL AKADEMIK',
        		'campus_id' => 1,
        		'isActive' => 'Y',
        		'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
        	],
        	[
        		'id' => 2,
        		'code' => 'HEP',
        		'name' => 'HAL EHWAL PELAJAR',
        		'description' => 'HAL EHWAL PELAJAR',
        		'campus_id' => 1,
        		'isActive' => 'Y',
        		'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
        	],
        	[
        		'id' => 3,
        		'code' => 'SEC',
        		'name' => 'BAHAGIAN KESELAMATAN',
        		'description' => 'BAHAGIAN KESELAMATAN',
        		'campus_id' => 1,
        		'isActive' => 'Y',
        		'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
        	]
        ]);
    }
}
