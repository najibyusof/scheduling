<?php

use Illuminate\Database\Seeder;
use App\Model\TimeSlot;
use App\Model\Slot;
use Carbon\Carbon;

class SlotsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Slot::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        foreach (TimeSlot::orderBy('id')->get() as $timeslot) {
            $start = Carbon::createFromFormat('H:i:s', $timeslot->start_time);
            $end = Carbon::createFromFormat('H:i:s', $timeslot->end_time);
            $duration = (int) $timeslot->duration;

            if ($duration <= 0) {
                continue;
            }

            $cursor = $start->copy();

            while ($cursor->lt($end)) {
                $slotEnd = $cursor->copy()->addMinutes($duration);

                if ($slotEnd->gt($end)) {
                    break;
                }

                Slot::create([
                    'time_slot_id' => $timeslot->id,
                    'start_time' => $cursor->format('H:i:s'),
                    'end_time' => $slotEnd->format('H:i:s'),
                    'isActive' => 'Y',
                ]);

                $cursor->addMinutes($duration);
            }
        }
    }
}
