<?php

use Illuminate\Database\Seeder;
use App\Model\LecturerConfig;
use App\User;
use Carbon\Carbon;

class LectureConfigTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $tlc = LecturerConfig::select('lecturer_id')->get();
        foreach (User::where('role_id',5)->whereNotIn('username',['dev','admin'])->whereNotIn('users_id',$tlc)->get() as $lecturers){
            $lc = LecturerConfig::create([
                'lecturer_configs_id'=>generateId('LC','lecturer_configs','lecturer_configs_id'),
                'lecturer_id'=>$lecturers->users_id,
                'max_hour_day'=>4,
                'max_hour_week'=>20,
                'backtoback'=>'Y',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
            ]);
        }
    }
}
