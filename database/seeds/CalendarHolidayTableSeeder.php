<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class CalendarHolidayTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');
        $holidayIds = DB::table('holiday')->pluck('id', 'holiday_name');
        $stateCodes = DB::table('state')->pluck('state_code');

        $entries = [
            2026 => [
                ['NEW YEAR', '2026-01-01', '2026-01-01'],
                ['THAIPUSAM', '2026-02-01', '2026-02-01'],
                ['CHINESE NEW YEAR', '2026-02-17', '2026-02-18'],
                ['NUZUL AL-QURAN', '2026-03-08', '2026-03-08'],
                ['HARI RAYA AIDILFITRI', '2026-03-21', '2026-03-22'],
                ['LABOUR DAY', '2026-05-01', '2026-05-01'],
                ['HARI RAYA AIDILADHA', '2026-05-27', '2026-05-28'],
                ['WESAK DAY', '2026-05-31', '2026-05-31'],
                ['AGONG BIRTHDAY', '2026-06-01', '2026-06-01'],
                ['AWAL MUHARRAM', '2026-06-17', '2026-06-17'],
                ['MERDEKA DAY', '2026-08-31', '2026-08-31'],
                ['MALAYSIA DAY', '2026-09-16', '2026-09-16'],
                ['DEEPAVALI', '2026-11-08', '2026-11-08'],
                ['CHRISTMAS', '2026-12-25', '2026-12-25'],
            ],
            2027 => [
                ['NEW YEAR', '2027-01-01', '2027-01-01'],
                ['THAIPUSAM', '2027-01-22', '2027-01-22'],
                ['CHINESE NEW YEAR', '2027-02-06', '2027-02-07'],
                ['NUZUL AL-QURAN', '2027-02-26', '2027-02-26'],
                ['HARI RAYA AIDILFITRI', '2027-03-10', '2027-03-11'],
                ['LABOUR DAY', '2027-05-01', '2027-05-01'],
                ['HARI RAYA AIDILADHA', '2027-05-17', '2027-05-18'],
                ['WESAK DAY', '2027-05-20', '2027-05-20'],
                ['AWAL MUHARRAM', '2027-06-06', '2027-06-06'],
                ['AGONG BIRTHDAY', '2027-06-07', '2027-06-07'],
                ['MERDEKA DAY', '2027-08-31', '2027-08-31'],
                ['MALAYSIA DAY', '2027-09-16', '2027-09-16'],
                ['DEEPAVALI', '2027-10-29', '2027-10-29'],
                ['CHRISTMAS', '2027-12-25', '2027-12-25'],
            ],
        ];

        $holidaySeq = 1;
        $stateSeq = 1;

        foreach ($entries as $yearValue => $holidays) {
            $year = DB::table('year')->where('year', $yearValue)->first();
            if (!$year) {
                continue;
            }

            foreach ($holidays as $holiday) {
                $holidayId = $holidayIds[$holiday[0]] ?? DB::table('holiday')->where('holiday_name', $holiday[0])->value('id');
                if (!$holidayId) {
                    continue;
                }

                $calendarHolidayId = 'CH' . $yearValue . str_pad($holidaySeq, 6, '0', STR_PAD_LEFT);

                DB::table('calendar_holiday')->insertOrIgnore([
                    'calendar_holiday_id' => $calendarHolidayId,
                    'holiday_id' => $holidayId,
                    'holiday_start_date' => $holiday[1],
                    'holiday_end_date' => $holiday[2],
                    'created_at' => $now,
                    'updated_at' => $now,
                    'holiday_year_id' => (string) $year->id,
                    'isActive' => 'Y',
                ]);

                foreach ($stateCodes as $stateCode) {
                    DB::table('calendar_holiday_state')->insertOrIgnore([
                        'calendar_holiday_state_id' => 'CS' . str_pad($stateSeq, 8, '0', STR_PAD_LEFT),
                        'calendar_holiday_id' => $calendarHolidayId,
                        'state_code' => $stateCode,
                    ]);
                    $stateSeq++;
                }

                $holidaySeq++;
            }
        }
    }
}
