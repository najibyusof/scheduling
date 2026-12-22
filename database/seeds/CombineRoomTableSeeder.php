<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class CombineRoomTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');

        DB::table('combine_room')->insert([
            [
                'id'=>1,
                'combine_room_code'=>'CR01',
                'combine_room_name'=>'Combined Room 1 and 2',
                'start_date'=>'2026-12-20',
                'end_date'=>'2027-12-31',
                'combined_room'=>'1,2',
                'campus_id'=>2,
                'faculty_id'=>1,
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
            [
                'id'=>2,
                'combine_room_code'=>'CR02',
                'combine_room_name'=>'Combined Room 3 and 4',
                'start_date'=>'2026-12-20',
                'end_date'=>'2027-12-31',
                'combined_room'=>'3,4',
                'campus_id'=>2,
                'faculty_id'=>1,
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
        ]);

        DB::table('combine_room_lists')->insert([
            [
                'combine_room_id'=>1,
                'room_id'=>1,
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
            [
                'combine_room_id'=>1,
                'room_id'=>2,
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
            [
                'combine_room_id'=>2,
                'room_id'=>3,
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
            [
                'combine_room_id'=>2,
                'room_id'=>4,
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
        ]);
    }
}
