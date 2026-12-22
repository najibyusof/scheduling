<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class LecturerTrackTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');

        DB::table('lecturer_tracks')->insertOrIgnore([
            [
                'id'=>1,
                'lecturer_track_code'=>'AT',
                'lecturer_track_name'=>'Administration Track',
                'lecturer_track_grade'=>'DM52',
                'lecturer_track_faculty_id'=>1,
                'hour_per_day'=>6,
                'hour_per_week'=>18,
                'isActive'=>'Y',
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
            [
                'id'=>2,
                'lecturer_track_code'=>'PT',
                'lecturer_track_name'=>'Professional Track',
                'lecturer_track_grade'=>'N36',
                'lecturer_track_faculty_id'=>1,
                'hour_per_day'=>8,
                'hour_per_week'=>20,
                'isActive'=>'Y',
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
            [
                'id'=>3,
                'lecturer_track_code'=>'RT',
                'lecturer_track_name'=>'Research Track',
                'lecturer_track_grade'=>'W48',
                'lecturer_track_faculty_id'=>1,
                'hour_per_day'=>6,
                'hour_per_week'=>18,
                'isActive'=>'Y',
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
            [
                'id'=>4,
                'lecturer_track_code'=>'TT',
                'lecturer_track_name'=>'Teaching Track',
                'lecturer_track_grade'=>'S22',
                'lecturer_track_faculty_id'=>1,
                'hour_per_day'=>8,
                'hour_per_week'=>20,
                'isActive'=>'Y',
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
        ]);
    }
}
