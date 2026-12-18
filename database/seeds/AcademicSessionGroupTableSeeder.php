<?php

use Illuminate\Database\Seeder;
use App\Model\AcademicSessionGroup;
use Carbon\Carbon;

class AcademicSessionGroupTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        AcademicSessionGroup::updateOrCreate(
            [
                'id'=>1
            ],
	        [
                'academic_session_group_name'=>'Group A',
                'academic_session_group_desc'=>'Group A',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ]
        );
        AcademicSessionGroup::updateOrCreate(
        	[
                'id'=>2,
            ],
            [
	        	'academic_session_group_name'=>'Group B',
                'academic_session_group_desc'=>'Group B',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ]
        );
        AcademicSessionGroup::updateOrCreate(
        	[
                'id'=>3,
            ],
            [
	        	'academic_session_group_name'=>'Group C',
                'academic_session_group_desc'=>'Group C',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ]
        );
        AcademicSessionGroup::updateOrCreate(
        	[
	        	'id'=>4,
            ],
            [
                'academic_session_group_name'=>'All',
                'academic_session_group_desc'=>'All',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ]
        );
        AcademicSessionGroup::updateOrCreate(
        	[
                'id'=>5,
            ],
            [
	        	'academic_session_group_name'=>'Uncategorized',
                'academic_session_group_desc'=>'Uncategorized',
	        	'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        	]
        );
    }
}
