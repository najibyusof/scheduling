<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class RoomTypeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('room_types')->insertOrIgnore([
            [
                'id'=>1,
                'room_type_name'=>'LECTURE HALL',
                'room_type_description'=>'Lecture hall for large classes',
                'isActive'=>'Y',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
            [
                'id'=>2,
                'room_type_name'=>'TUTORIAL ROOM',
                'room_type_description'=>'Room for tutorial and small classes',
                'isActive'=>'Y',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
            [
                'id'=>3,
                'room_type_name'=>'LABORATORY',
                'room_type_description'=>'Laboratory for practical work',
                'isActive'=>'Y',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
            [
                'id'=>4,
                'room_type_name'=>'STUDIO',
                'room_type_description'=>'Studio for practical and creative work',
                'isActive'=>'Y',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
        ]);
    }
}
