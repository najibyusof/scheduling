<?php

use Illuminate\Database\Seeder;
use App\Model\ClassesConstraints;
use App\Model\Class_;
use Carbon\Carbon;

class ClassConstraintTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        ClassesConstraints::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Rooms with suitability 1 (KULIAH) on campus 2.
        $rooms = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54];
        $timeRanges = [
            ['08:00:00', '12:00:00'],
            ['14:00:00', '17:00:00'],
            ['09:00:00', '15:00:00'],
            ['10:00:00', '16:00:00'],
        ];

        $counter = 0;

        foreach (Class_::orderBy('id')->get() as $class) {
            $frequency = max(1, (int) $class->frequency);

            for ($a = 0; $a < $frequency; $a++) {
                $scenario = $counter % 7;
                $data = [
                    'class_id' => $class->id,
                    'prefer_start_time' => null,
                    'prefer_end_time' => null,
                    'prefer_day' => null,
                    'prefer_room' => null,
                    'block_slot' => 'N',
                    'same_day' => 'N',
                    'priority' => 20,
                ];

                switch ($scenario) {
                    case 0:
                        // Default: no preference.
                        $data['priority'] = 20;
                        break;
                    case 1:
                        // Preferred day only. Allow another session of the same class on that day.
                        $data['prefer_day'] = (string) (($counter % 5) + 1);
                        $data['same_day'] = 'Y';
                        $data['priority'] = 5;
                        break;
                    case 2:
                        // Preferred time range.
                        $range = $timeRanges[$counter % count($timeRanges)];
                        $data['prefer_start_time'] = $range[0];
                        $data['prefer_end_time'] = $range[1];
                        $data['priority'] = 5;
                        break;
                    case 3:
                        // Preferred room.
                        $data['prefer_room'] = (string) $rooms[$counter % count($rooms)];
                        $data['priority'] = 10;
                        break;
                    case 4:
                        // Blocked slot: allow recess and lecturer block slot.
                        $data['block_slot'] = 'Y';
                        $data['priority'] = 1;
                        break;
                    case 5:
                        // Same day allowed for repeated sessions.
                        $data['same_day'] = 'Y';
                        $data['priority'] = 10;
                        break;
                    default:
                        // Combined day and time preferences.
                        $range = $timeRanges[$counter % count($timeRanges)];
                        $data['prefer_day'] = (string) (($counter % 5) + 1);
                        $data['prefer_start_time'] = $range[0];
                        $data['prefer_end_time'] = $range[1];
                        $data['same_day'] = 'Y';
                        $data['priority'] = 2;
                        break;
                }

                ClassesConstraints::create($data);
                $counter++;
            }
        }
    }
}
