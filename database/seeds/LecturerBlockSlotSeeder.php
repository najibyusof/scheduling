<?php

use Illuminate\Database\Seeder;
use App\Model\SubjectLecturer;
use Carbon\Carbon;

class LecturerBlockSlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');
        $lecturerIds = SubjectLecturer::orderBy('id')->pluck('lecturer_id')->unique()->all();

        foreach ($lecturerIds as $index => $lecturerId) {
            $configId = DB::table('lecturer_configs')->where('lecturer_id', $lecturerId)->value('lecturer_configs_id');

            if (!$configId) {
                continue;
            }

            $exists = DB::table('lecturer_block_slots')
                ->where('lecturer_configs_id', $configId)
                ->where('day_id', 1)
                ->where('start_time', '08:00:00')
                ->where('end_time', '10:00:00')
                ->exists();

            if ($exists) {
                continue;
            }

            // Block Monday 08:00-10:00 for these lecturers.
            DB::table('lecturer_block_slots')->insert([
                'lecturer_block_slots_id' => generateId('LB', 'lecturer_block_slots', 'lecturer_block_slots_id'),
                'lecturer_configs_id' => $configId,
                'day_id' => 1,
                'start_time' => '08:00:00',
                'end_time' => '10:00:00',
                'allday' => 'N',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
