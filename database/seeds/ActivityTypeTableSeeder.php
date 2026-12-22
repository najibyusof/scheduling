<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ActivityTypeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');

        DB::table('activity_types')->insertOrIgnore([
            [
                'id'=>1,
                'activity_type_name'=>'Registration',
                'activity_type_description'=>'Registration and enrolment activities',
                'activity_type_display_order'=>1,
                'isActive'=>'Y',
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
            [
                'id'=>2,
                'activity_type_name'=>'Teaching and Learning',
                'activity_type_description'=>'Teaching and learning activities',
                'activity_type_display_order'=>2,
                'isActive'=>'Y',
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
            [
                'id'=>3,
                'activity_type_name'=>'Examination',
                'activity_type_description'=>'Assessment and examination activities',
                'activity_type_display_order'=>3,
                'isActive'=>'Y',
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
            [
                'id'=>4,
                'activity_type_name'=>'Semester Break',
                'activity_type_description'=>'Semester break and holiday activities',
                'activity_type_display_order'=>4,
                'isActive'=>'Y',
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
        ]);
    }
}
