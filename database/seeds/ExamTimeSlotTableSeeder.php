<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ExamTimeSlotTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');

        DB::table('exam_time_slots')->insert([
            [
                'id' => 1,
                'name' => 'EXAM SLOT MORNING',
                'description' => 'Morning examination sessions',
                'slot_count' => 2,
                'isActive' => 'Y',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'name' => 'EXAM SLOT AFTERNOON',
                'description' => 'Afternoon examination sessions',
                'slot_count' => 2,
                'isActive' => 'Y',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('exam_time_slot_details')->insert([
            ['exam_time_slots_id' => 1, 'day_id' => 1, 'start_time' => '09:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 1, 'day_id' => 2, 'start_time' => '09:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 1, 'day_id' => 3, 'start_time' => '09:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 1, 'day_id' => 4, 'start_time' => '09:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 1, 'day_id' => 5, 'start_time' => '09:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 1, 'day_id' => 1, 'start_time' => '11:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 1, 'day_id' => 2, 'start_time' => '11:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 1, 'day_id' => 3, 'start_time' => '11:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 1, 'day_id' => 4, 'start_time' => '11:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 1, 'day_id' => 5, 'start_time' => '11:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 2, 'day_id' => 1, 'start_time' => '14:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 2, 'day_id' => 2, 'start_time' => '14:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 2, 'day_id' => 3, 'start_time' => '14:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 2, 'day_id' => 4, 'start_time' => '14:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 2, 'day_id' => 5, 'start_time' => '14:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 2, 'day_id' => 1, 'start_time' => '16:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 2, 'day_id' => 2, 'start_time' => '16:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 2, 'day_id' => 3, 'start_time' => '16:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 2, 'day_id' => 4, 'start_time' => '16:00:00', 'created_at' => $now, 'updated_at' => $now],
            ['exam_time_slots_id' => 2, 'day_id' => 5, 'start_time' => '16:00:00', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('exam_slot_weekends')->insert([
            [
                'exam_time_slot_id' => 1,
                'weekend_id' => 6,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'exam_time_slot_id' => 1,
                'weekend_id' => 7,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'exam_time_slot_id' => 2,
                'weekend_id' => 6,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'exam_time_slot_id' => 2,
                'weekend_id' => 7,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
