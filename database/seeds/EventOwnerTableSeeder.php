<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class EventOwnerTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');

        DB::table('event_owner')->insertOrIgnore([
            [
                'id'=>1,
                'event_owner_name'=>'Academic Affairs',
                'event_owner_description'=>'Academic Affairs Department',
                'isActive'=>'Y',
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
            [
                'id'=>2,
                'event_owner_name'=>'Examination Unit',
                'event_owner_description'=>'Examination and Assessment Unit',
                'isActive'=>'Y',
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
            [
                'id'=>3,
                'event_owner_name'=>'Student Affairs',
                'event_owner_description'=>'Student Affairs Department',
                'isActive'=>'Y',
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
            [
                'id'=>4,
                'event_owner_name'=>'Academic Registry',
                'event_owner_description'=>'Academic Registry Office',
                'isActive'=>'Y',
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
        ]);
    }
}
