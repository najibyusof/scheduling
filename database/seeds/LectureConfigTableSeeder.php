<?php

use Illuminate\Database\Seeder;
use App\Model\LecturerConfig;
use App\User;

class LectureConfigTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $configured = LecturerConfig::pluck('lecturer_id');

        $index = 0;

        foreach (User::where('role_id', 5)->whereNotIn('users_id', $configured)->get() as $lecturer) {
            LecturerConfig::create([
                'lecturer_configs_id' => generateId('LC', 'lecturer_configs', 'lecturer_configs_id'),
                'lecturer_id' => $lecturer->users_id,
                'max_hour_day' => 4,
                'max_hour_week' => 20,
                'backtoback' => ($index % 3 === 0) ? 'N' : 'Y',
            ]);

            $index++;
        }
    }
}
