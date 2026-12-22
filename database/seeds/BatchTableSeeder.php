<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class BatchTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');

        DB::table('batches')->insertOrIgnore([
            [
                'id' => 1,
                'name' => 'BATCH 1',
                'description' => 'First intake group for the academic session',
                'isActive' => 'Y',
                'slim_id' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'name' => 'BATCH 2',
                'description' => 'Second intake group for the academic session',
                'isActive' => 'Y',
                'slim_id' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'name' => 'BATCH 3',
                'description' => 'Third intake group for the academic session',
                'isActive' => 'Y',
                'slim_id' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $calendarId = DB::table('academic_calendar')->orderBy('academic_calendar_id')->value('academic_calendar_id');
        if ($calendarId) {
            foreach ([1, 2, 3] as $batchId) {
                DB::table('academic_calendar_batches')->updateOrInsert(
                    [
                        'academic_calendar_id' => $calendarId,
                        'batch_id' => $batchId,
                    ],
                    [
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }
    }
}
