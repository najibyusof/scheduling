<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\RoomController;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use ReflectionMethod;
use Tests\TestCase;

class RoomCalendarConsistencyTest extends TestCase
{
    private const ROOM_WITH_EVENTS = 101;
    private const ROOMS_WITHOUT_EVENTS = [102, 103];

    protected function setUp(): void
    {
        parent::setUp();

        $this->createTables();
        $this->seedCalendarData();
    }

    public function test_room_calendar_and_edit_calendar_match_for_room_with_events(): void
    {
        $calendar = $this->calendarSnapshot(self::ROOM_WITH_EVENTS);
        $editCalendar = $this->editCalendarSnapshot(self::ROOM_WITH_EVENTS);

        $this->assertCount(2, $calendar['events']);
        $this->assertSame($editCalendar, $calendar);
        $this->assertSame(Carbon::today()->addDays(10)->format('Y-m-d'), $calendar['defaultDate']);

        $events = collect($calendar['events'])->keyBy('id');
        $timetablePopup = $events['tt-1']['description'];
        $examPopup = $events['ex-1']['description'];

        $this->assertStringContainsString('Timetable', $timetablePopup);
        $this->assertStringContainsString('Subject: CS101 - Computer Science', $timetablePopup);
        $this->assertStringContainsString('Lecturer: Dr Lecturer', $timetablePopup);
        $this->assertStringContainsString('Time: 08:00 - 09:00', $timetablePopup);

        $this->assertStringContainsString('Examination', $examPopup);
        $this->assertStringContainsString('Exam: Final Exam', $examPopup);
        $this->assertStringContainsString('Invigilator: Dr Invigilator', $examPopup);
        $this->assertStringContainsString('Time: 09:00 - 10:30', $examPopup);
    }

    public function test_room_calendar_and_edit_calendar_match_for_rooms_without_events(): void
    {
        $today = Carbon::today()->format('Y-m-d');

        foreach (self::ROOMS_WITHOUT_EVENTS as $roomId) {
            $calendar = $this->calendarSnapshot($roomId);
            $editCalendar = $this->editCalendarSnapshot($roomId);

            $this->assertSame([], $calendar['events']);
            $this->assertSame($today, $calendar['defaultDate']);
            $this->assertSame($editCalendar, $calendar);
        }
    }

    private function calendarSnapshot(int $roomId): array
    {
        $data = (new RoomController())->calendar(encrypt($roomId))->getData();

        return [
            'events' => $data['events'],
            'defaultDate' => $data['defaultDate'],
        ];
    }

    private function editCalendarSnapshot(int $roomId): array
    {
        $controller = new RoomController();
        $events = $controller->getRoomCalendar($roomId);

        $method = new ReflectionMethod(RoomController::class, 'calendarDefaultDate');
        $method->setAccessible(true);

        return [
            'events' => $events,
            'defaultDate' => $method->invoke($controller, $events),
        ];
    }

    private function createTables(): void
    {
        foreach (['room_types', 'level', 'campus', 'zone'] as $tableName) {
            Schema::create($tableName, function ($table) {
                $table->id();
            });
        }

        Schema::create('building', function ($table) {
            $table->id();
            $table->unsignedBigInteger('campus_id');
            $table->unsignedBigInteger('zone_id');
        });

        Schema::create('room', function ($table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('building_id');
            $table->unsignedBigInteger('level_id');
            $table->unsignedBigInteger('room_type_id');
        });

        Schema::create('users', function ($table) {
            $table->unsignedBigInteger('users_id')->primary();
            $table->string('name');
        });

        Schema::create('subject', function ($table) {
            $table->id();
            $table->string('subject_code');
            $table->string('subject_name');
        });

        Schema::create('classes', function ($table) {
            $table->id();
            $table->string('classes_name');
        });

        Schema::create('slots', function ($table) {
            $table->id();
            $table->string('start_time');
            $table->string('end_time');
        });

        Schema::create('class_activities', function ($table) {
            $table->id();
            $table->string('name');
        });

        Schema::create('timetable_details', function ($table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedBigInteger('room_id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('group_id');
            $table->unsignedBigInteger('lecturer_id');
            $table->unsignedBigInteger('slot_id');
            $table->unsignedBigInteger('class_activity_id');
            $table->date('slot_date');
        });

        Schema::create('subject_exam_papers', function ($table) {
            $table->id();
            $table->string('paper_code');
            $table->string('paper_name');
            $table->integer('duration');
        });

        Schema::create('examinations', function ($table) {
            $table->unsignedBigInteger('examinations_id')->primary();
            $table->string('name');
        });

        Schema::create('exam_time_slot_details', function ($table) {
            $table->id();
            $table->string('start_time');
        });

        Schema::create('examination_courses', function ($table) {
            $table->unsignedBigInteger('examination_course_id')->primary();
            $table->string('invigilator');
        });

        Schema::create('examination_details', function ($table) {
            $table->id();
            $table->unsignedBigInteger('room_id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('subject_exam_papers_id');
            $table->unsignedBigInteger('examinations_id');
            $table->unsignedBigInteger('examination_course_id');
            $table->unsignedBigInteger('slot_id');
            $table->date('slot_date');
        });
    }

    private function seedCalendarData(): void
    {
        DB::table('building')->insert(['id' => 1, 'campus_id' => 1, 'zone_id' => 1]);

        DB::table('room')->insert([
            ['id' => self::ROOM_WITH_EVENTS, 'name' => 'Test Room A', 'building_id' => 1, 'level_id' => 1, 'room_type_id' => 1],
            ['id' => self::ROOMS_WITHOUT_EVENTS[0], 'name' => 'Test Room B', 'building_id' => 1, 'level_id' => 1, 'room_type_id' => 1],
            ['id' => self::ROOMS_WITHOUT_EVENTS[1], 'name' => 'Test Room C', 'building_id' => 1, 'level_id' => 1, 'room_type_id' => 1],
        ]);

        DB::table('users')->insert([
            ['users_id' => 1, 'name' => 'Dr Lecturer'],
            ['users_id' => 2, 'name' => 'Dr Invigilator'],
        ]);

        DB::table('subject')->insert(['id' => 1, 'subject_code' => 'CS101', 'subject_name' => 'Computer Science']);
        DB::table('classes')->insert(['id' => 1, 'classes_name' => 'Group A']);
        DB::table('slots')->insert(['id' => 1, 'start_time' => '08:00:00', 'end_time' => '09:00:00']);
        DB::table('class_activities')->insert(['id' => 1, 'name' => 'KULIAH']);

        DB::table('timetable_details')->insert([
            'id' => 1,
            'room_id' => self::ROOM_WITH_EVENTS,
            'subject_id' => 1,
            'group_id' => 1,
            'lecturer_id' => 1,
            'slot_id' => 1,
            'class_activity_id' => 1,
            'slot_date' => Carbon::today()->subDays(30)->format('Y-m-d'),
        ]);

        DB::table('subject_exam_papers')->insert(['id' => 1, 'paper_code' => 'P1', 'paper_name' => 'Paper 1', 'duration' => 90]);
        DB::table('examinations')->insert(['examinations_id' => 1, 'name' => 'Final Exam']);
        DB::table('exam_time_slot_details')->insert(['id' => 1, 'start_time' => '09:00:00']);
        DB::table('examination_courses')->insert(['examination_course_id' => 1, 'invigilator' => '2']);

        DB::table('examination_details')->insert([
            'id' => 1,
            'room_id' => self::ROOM_WITH_EVENTS,
            'subject_id' => 1,
            'subject_exam_papers_id' => 1,
            'examinations_id' => 1,
            'examination_course_id' => 1,
            'slot_id' => 1,
            'slot_date' => Carbon::today()->addDays(10)->format('Y-m-d'),
        ]);
    }
}
