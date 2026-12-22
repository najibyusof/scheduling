<?php

use Illuminate\Database\Seeder;
use App\Model\TimeSlot;
use App\Model\studyMode;
use Carbon\Carbon;

class TimeslotTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach (studyMode::get() as $mode){
            $ts = TimeSlot::updateOrCreate(
                [
                    'study_mode_id'=>$mode->id,
                    'campus_id'=>2,
                    'name'=>'TIME SLOT '.$mode->study_mode_name,
                ],
                [
                    'start_time'=>'08:00:00',
                    'end_time'=>'18:00:00',
                    'start_day'=>1,
                    'end_day'=>5,
                    'duration'=>30,
                    'patern'=>2,
                ]
            );
        }
    }
}
