<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Model\LecturerTrackPresetting;

class LecturerTrackPresettingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('lecturer_track_presetting')->insertOrIgnore([
            [
                'id'=>1,
                'lecturer_track_presetting_code'=>'AT',
                'lecturer_track_presetting_name'=>'Administration Track',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
            [
                'id'=>2,
                'lecturer_track_presetting_code'=>'PT',
                'lecturer_track_presetting_name'=>'Professional Track',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
            [
                'id'=>3,
                'lecturer_track_presetting_code'=>'RT',
                'lecturer_track_presetting_name'=>'Research Track',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
            [
                'id'=>4,
                'lecturer_track_presetting_code'=>'TT',
                'lecturer_track_presetting_name'=>'Teaching Track',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ]
        ]);
    }
}
