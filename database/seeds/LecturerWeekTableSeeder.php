<?php

use Illuminate\Database\Seeder;
use App\Model\AcademicSession;
use App\Model\LecturerWeek;
use Carbon\Carbon;

class LecturerWeekTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach (AcademicSession::orderBy('id')->get() as $session) {
            if (!$session->start_date || !$session->end_date) {
                continue;
            }

            $start = Carbon::parse($session->start_date)->startOfDay();
            $end = Carbon::parse($session->end_date)->startOfDay();
            $totalDays = $start->diffInDays($end) + 1;
            $weekCount = min(14, $totalDays);

            for ($i = 1; $i <= $weekCount; $i++) {
                $offsetStart = (int) floor(($i - 1) * $totalDays / $weekCount);
                $offsetEnd = (int) floor($i * $totalDays / $weekCount) - 1;

                LecturerWeek::updateOrCreate(
                    [
                        'academic_session_id' => $session->id,
                        'lecturer_week_name' => 'Week '.$i,
                    ],
                    [
                        'lecturer_week_start_date' => $start->copy()->addDays($offsetStart)->toDateString(),
                        'lecturer_week_end_date' => $start->copy()->addDays($offsetEnd)->toDateString(),
                    ]
                );
            }
        }
    }
}
