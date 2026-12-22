<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ConstraintTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');

        $constraints = [
            [
                'constraint_id' => 'CT0001',
                'constraint_name' => 'TIME PREFERENCE',
                'constraint_description' => 'Prefer classes within allowed time slots',
                'constraint_function_name' => 'checkTimePreference',
                'constraint_type_id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
                'isActive' => 'Y',
            ],
            [
                'constraint_id' => 'CT0002',
                'constraint_name' => 'ROOM CAPACITY',
                'constraint_description' => 'Ensure room capacity meets class size',
                'constraint_function_name' => 'checkRoomCapacity',
                'constraint_type_id' => 2,
                'created_at' => $now,
                'updated_at' => $now,
                'isActive' => 'Y',
            ],
            [
                'constraint_id' => 'CT0003',
                'constraint_name' => 'LECTURER AVAILABILITY',
                'constraint_description' => 'Avoid scheduling lecturer when unavailable',
                'constraint_function_name' => 'checkLecturerAvailability',
                'constraint_type_id' => 3,
                'created_at' => $now,
                'updated_at' => $now,
                'isActive' => 'Y',
            ],
            [
                'constraint_id' => 'CT0004',
                'constraint_name' => 'GROUP CONFLICT',
                'constraint_description' => 'Prevent student group timetable clashes',
                'constraint_function_name' => 'checkGroupConflict',
                'constraint_type_id' => 4,
                'created_at' => $now,
                'updated_at' => $now,
                'isActive' => 'Y',
            ],
        ];

        foreach ($constraints as $constraint) {
            DB::table('constraint')->updateOrInsert(
                ['constraint_id' => $constraint['constraint_id']],
                $constraint
            );
        }
    }
}
