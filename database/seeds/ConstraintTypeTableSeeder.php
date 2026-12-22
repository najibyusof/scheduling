<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ConstraintTypeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');

        DB::table('constraint_type')->insertOrIgnore([
            [
                'id' => 1,
                'constraint_type_name' => 'TIME CONSTRAINT',
                'constraint_type_description' => 'Rules that restrict timetable time slots',
                'created_at' => $now,
                'updated_at' => $now,
                'isActive' => 'Y',
            ],
            [
                'id' => 2,
                'constraint_type_name' => 'ROOM CONSTRAINT',
                'constraint_type_description' => 'Rules that restrict room selection',
                'created_at' => $now,
                'updated_at' => $now,
                'isActive' => 'Y',
            ],
            [
                'id' => 3,
                'constraint_type_name' => 'LECTURER CONSTRAINT',
                'constraint_type_description' => 'Rules that restrict lecturer scheduling',
                'created_at' => $now,
                'updated_at' => $now,
                'isActive' => 'Y',
            ],
            [
                'id' => 4,
                'constraint_type_name' => 'GROUP CONSTRAINT',
                'constraint_type_description' => 'Rules that restrict student group scheduling',
                'created_at' => $now,
                'updated_at' => $now,
                'isActive' => 'Y',
            ],
        ]);
    }
}
