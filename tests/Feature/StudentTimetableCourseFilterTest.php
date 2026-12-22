<?php

namespace Tests\Feature;

use App\Http\Controllers\StudentViewController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StudentTimetableCourseFilterTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('campus', function ($table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->string('name');
        });

        Schema::create('zone', function ($table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->string('name');
        });

        Schema::create('academic_session', function ($table) {
            $table->bigIncrements('id');
            $table->string('academic_session_name');
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('calendar_day', function ($table) {
            $table->bigIncrements('id');
            $table->string('name');
        });

        Schema::create('room', function ($table) {
            $table->bigIncrements('id');
            $table->string('name');
        });

        Schema::create('slots', function ($table) {
            $table->bigIncrements('id');
            $table->string('start_time');
            $table->string('end_time');
        });

        Schema::create('subject', function ($table) {
            $table->bigIncrements('id');
            $table->string('subject_code');
            $table->string('subject_name');
        });

        Schema::create('classes', function ($table) {
            $table->bigIncrements('id');
            $table->string('classes_name');
        });

        Schema::create('group', function ($table) {
            $table->bigIncrements('id');
            $table->string('group_name');
        });

        Schema::create('class_student_groups', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('group_id');
        });

        Schema::create('users', function ($table) {
            $table->string('users_id')->primary();
            $table->string('name');
        });

        Schema::create('timetables', function ($table) {
            $table->string('timetables_id')->primary();
            $table->string('name');
            $table->unsignedBigInteger('campus_id');
            $table->unsignedBigInteger('faculty_id');
            $table->unsignedBigInteger('academicsession_id');
            $table->char('publish_status', 1)->default('N');
            $table->char('isdisplay', 1)->default('N');
        });

        Schema::create('timetable_details', function ($table) {
            $table->bigIncrements('id');
            $table->string('timetables_id');
            $table->unsignedBigInteger('day_id');
            $table->unsignedBigInteger('room_id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('group_id');
            $table->unsignedBigInteger('slot_id');
            $table->string('lecturer_id');
        });

        DB::table('campus')->insert([
            ['id' => 1, 'code' => 'B10', 'name' => 'Kampus Dengkil'],
            ['id' => 2, 'code' => 'B', 'name' => 'Kampus Shah Alam'],
        ]);

        DB::table('zone')->insert([
            ['id' => 1, 'code' => 'AC', 'name' => 'FACULTY OF ACCOUNTANCY'],
            ['id' => 2, 'code' => 'AA', 'name' => 'ARSHAD AYUB GRADUATE BUSINESS SCHOOL'],
        ]);

        DB::table('academic_session')->insert([
            'id' => 1,
            'academic_session_name' => 'Academic Session 1',
            'isActive' => 'Y',
        ]);

        DB::table('calendar_day')->insert([
            'id' => 4,
            'name' => 'THURSDAY',
        ]);

        DB::table('room')->insert([
            ['id' => 30, 'name' => 'ROOM 30'],
            ['id' => 31, 'name' => 'ROOM 31'],
        ]);

        DB::table('slots')->insert([
            'id' => 19,
            'start_time' => '16:00:00',
            'end_time' => '17:00:00',
        ]);

        DB::table('subject')->insert([
            ['id' => 38, 'subject_code' => 'C37', 'subject_name' => 'COURSE_37'],
            ['id' => 39, 'subject_code' => 'HID37', 'subject_name' => 'HIDDEN_COURSE_37'],
        ]);

        DB::table('classes')->insert([
            ['id' => 113, 'classes_name' => 'Class COURSE_37C2'],
            ['id' => 114, 'classes_name' => 'Class HIDDEN_37C2'],
        ]);

        DB::table('group')->insert([
            ['id' => 1, 'group_name' => 'GRP-SC37C2'],
            ['id' => 2, 'group_name' => 'GRP-SHID37C2'],
        ]);

        DB::table('class_student_groups')->insert([
            ['class_id' => 113, 'group_id' => 1],
            ['class_id' => 114, 'group_id' => 2],
        ]);

        DB::table('users')->insert([
            'users_id' => 'US2026122000001',
            'name' => 'LECTURER ONE',
        ]);

        DB::table('timetables')->insert([
            [
                'timetables_id' => 'TTTESTPUB000001',
                'name' => 'Published timetable',
                'campus_id' => 1,
                'faculty_id' => 1,
                'academicsession_id' => 1,
                'publish_status' => 'Y',
                'isdisplay' => 'Y',
            ],
            [
                'timetables_id' => 'TTTESTHID000001',
                'name' => 'Hidden timetable',
                'campus_id' => 1,
                'faculty_id' => 1,
                'academicsession_id' => 1,
                'publish_status' => 'N',
                'isdisplay' => 'N',
            ],
        ]);

        DB::table('timetable_details')->insert([
            [
                'timetables_id' => 'TTTESTPUB000001',
                'day_id' => 4,
                'room_id' => 30,
                'subject_id' => 38,
                'group_id' => 113,
                'slot_id' => 19,
                'lecturer_id' => 'US2026122000001',
            ],
            [
                'timetables_id' => 'TTTESTHID000001',
                'day_id' => 4,
                'room_id' => 31,
                'subject_id' => 39,
                'group_id' => 114,
                'slot_id' => 19,
                'lecturer_id' => 'US2026122000001',
            ],
        ]);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('timetable_details');
        Schema::dropIfExists('timetables');
        Schema::dropIfExists('users');
        Schema::dropIfExists('class_student_groups');
        Schema::dropIfExists('group');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('subject');
        Schema::dropIfExists('slots');
        Schema::dropIfExists('room');
        Schema::dropIfExists('calendar_day');
        Schema::dropIfExists('academic_session');
        Schema::dropIfExists('zone');
        Schema::dropIfExists('campus');

        parent::tearDown();
    }

    public function test_published_matching_course_returns_its_rows(): void
    {
        $json = $this->listTimetable(['course' => 'C37']);

        $this->assertSame(1, $json['recordsTotal']);
        $this->assertSame(1, $json['recordsFiltered']);
        $this->assertCount(1, $json['data']);
        $this->assertSame('C37', $json['data'][0]['subject_code']);
        $this->assertSame('COURSE_37', $json['data'][0]['subject_name']);
        $this->assertSame('ROOM 30', $json['data'][0]['name']);
        $this->assertSame('16:00:00', $json['data'][0]['start_time']);
        $this->assertSame('17:00:00', $json['data'][0]['end_time']);
        $this->assertSame('GRP-SC37C2', $json['data'][0]['groups_name']);

        $matchingFilters = $this->listTimetable([
            'campus' => 1,
            'faculty' => 1,
            'course' => 'C37',
        ]);

        $this->assertSame(1, $matchingFilters['recordsTotal']);
        $this->assertCount(1, $matchingFilters['data']);
    }

    public function test_publish_and_display_flags_are_each_required(): void
    {
        $published = DB::table('timetables')->where('timetables_id', 'TTTESTPUB000001');

        $published->update(['publish_status' => 'Y', 'isdisplay' => 'N']);
        $notDisplayed = $this->listTimetable(['course' => 'C37']);
        $this->assertSame(0, $notDisplayed['recordsTotal']);
        $this->assertSame([], $notDisplayed['data']);

        $published->update(['publish_status' => 'N', 'isdisplay' => 'Y']);
        $notPublished = $this->listTimetable(['course' => 'C37']);
        $this->assertSame(0, $notPublished['recordsTotal']);
        $this->assertSame([], $notPublished['data']);

        $published->update(['publish_status' => 'Y', 'isdisplay' => 'Y']);
        $visible = $this->listTimetable(['course' => 'C37']);
        $this->assertSame(1, $visible['recordsTotal']);
        $this->assertCount(1, $visible['data']);
    }

    public function test_hidden_timetable_returns_no_rows_for_matching_course(): void
    {
        $json = $this->listTimetable(['course' => 'HID37']);

        $this->assertSame(0, $json['recordsTotal']);
        $this->assertSame(0, $json['recordsFiltered']);
        $this->assertSame([], $json['data']);
    }

    public function test_mismatched_campus_or_faculty_with_matching_course_returns_no_rows(): void
    {
        $wrongCampus = $this->listTimetable([
            'campus' => 2,
            'faculty' => 1,
            'course' => 'C37',
        ]);

        $this->assertSame(0, $wrongCampus['recordsTotal']);
        $this->assertSame([], $wrongCampus['data']);

        $wrongFaculty = $this->listTimetable([
            'campus' => 1,
            'faculty' => 2,
            'course' => 'C37',
        ]);

        $this->assertSame(0, $wrongFaculty['recordsTotal']);
        $this->assertSame([], $wrongFaculty['data']);
    }

    private function listTimetable(array $filters): array
    {
        $response = app(StudentViewController::class)->listTimetable(
            Request::create('/icressjadual', 'POST', array_merge([
                'draw' => 1,
                'start' => 0,
                'length' => 25,
            ], $filters))
        );

        return json_decode($response->getContent(), true);
    }
}
