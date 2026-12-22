<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AbsentReasonTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');

        DB::table('absent_reason')->insertOrIgnore([
            [
                'id' => 1,
                'absent_reason_name' => 'MEDICAL LEAVE',
                'absent_reason_description' => 'Absent due to medical reason',
                'isActive' => 'Y',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'absent_reason_name' => 'PERSONAL LEAVE',
                'absent_reason_description' => 'Absent for personal reasons',
                'isActive' => 'Y',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'absent_reason_name' => 'OFFICIAL DUTY',
                'absent_reason_description' => 'Absent while on official university duty',
                'isActive' => 'Y',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 4,
                'absent_reason_name' => 'EMERGENCY LEAVE',
                'absent_reason_description' => 'Absent due to an emergency',
                'isActive' => 'Y',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
