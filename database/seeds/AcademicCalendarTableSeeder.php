<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AcademicCalendarTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');
        $year = DB::table('year')->where('year', 2026)->first();
        $session = DB::table('academic_session')->orderBy('id')->first();
        $program = DB::table('program')->orderBy('id')->first();

        $calendarId = 'AC2026122000001';

        DB::table('academic_calendar')->insertOrIgnore([
            [
                'academic_calendar_id'=>$calendarId,
                'academic_calendar_name'=>'Academic Calendar 2026/2027',
                'academic_calendar_description'=>'Academic calendar for session 2026/2027',
                'academic_calendar_year_id'=>$year ? $year->id : null,
                'program_id'=>$program ? $program->id : null,
                'academic_session_id'=>$session ? $session->id : null,
                'status_id'=>1,
                'isActive'=>'Y',
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
        ]);

        DB::table('academic_calendar_activity')->insertOrIgnore([
            [
                'academic_calendar_activity_id'=>'AT2026122000001',
                'academic_calendar_id'=>$calendarId,
                'academic_calendar_activity_name'=>'Course Registration',
                'academic_calendar_activity_description'=>'Course registration for semester 1',
                'activity_type_id'=>1,
                'event_owner_id'=>1,
                'start_date'=>'2026-09-01',
                'end_date'=>'2026-09-07',
                'text_color'=>'#3c8dbc',
                'student_visible'=>'Y',
                'isActive'=>'Y',
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
            [
                'academic_calendar_activity_id'=>'AT2026122000002',
                'academic_calendar_id'=>$calendarId,
                'academic_calendar_activity_name'=>'Teaching and Learning',
                'academic_calendar_activity_description'=>'Teaching and learning for semester 1',
                'activity_type_id'=>2,
                'event_owner_id'=>1,
                'start_date'=>'2026-09-08',
                'end_date'=>'2027-01-15',
                'text_color'=>'#00a65a',
                'student_visible'=>'Y',
                'isActive'=>'Y',
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
            [
                'academic_calendar_activity_id'=>'AT2026122000003',
                'academic_calendar_id'=>$calendarId,
                'academic_calendar_activity_name'=>'Final Examination',
                'academic_calendar_activity_description'=>'Final examination for semester 1',
                'activity_type_id'=>3,
                'event_owner_id'=>2,
                'start_date'=>'2027-01-18',
                'end_date'=>'2027-02-05',
                'text_color'=>'#dd4b39',
                'student_visible'=>'Y',
                'isActive'=>'Y',
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
            [
                'academic_calendar_activity_id'=>'AT2026122000004',
                'academic_calendar_id'=>$calendarId,
                'academic_calendar_activity_name'=>'Semester Break',
                'academic_calendar_activity_description'=>'Semester break after final examination',
                'activity_type_id'=>4,
                'event_owner_id'=>3,
                'start_date'=>'2027-02-08',
                'end_date'=>'2027-02-21',
                'text_color'=>'#f39c12',
                'student_visible'=>'Y',
                'isActive'=>'Y',
                'created_at'=>$now,
                'updated_at'=>$now,
            ],
        ]);
    }
}
