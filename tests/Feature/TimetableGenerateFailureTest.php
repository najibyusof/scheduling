<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TimetableGenerateFailureTest extends TestCase
{
    private const TIMETABLE_ID = 'TTTEST000000004';

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('timetables', function ($table) {
            $table->string('timetables_id', 15)->primary();
            $table->string('name', 50);
            $table->unsignedBigInteger('academicsession_id')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
        });

        Schema::create('room', function ($table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->string('name')->nullable();
            $table->string('isActive')->nullable();
            $table->integer('capacity')->nullable();
            $table->unsignedBigInteger('building_id')->nullable();
        });

        Schema::create('room_suitabilities', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('room_id');
            $table->unsignedBigInteger('suitability_id');
        });

        Schema::create('class_room_suitabilities', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('classes_id');
            $table->unsignedBigInteger('suitabilities_id');
        });

        Schema::create('timetable_spaces', function ($table) {
            $table->bigIncrements('id');
            $table->string('timetables_id', 15);
            $table->unsignedBigInteger('room_id');
        });

        Schema::create('subject', function ($table) {
            $table->bigIncrements('id');
            $table->string('subject_name')->nullable();
            $table->string('subject_code')->nullable();
            $table->string('over_recess_hour')->nullable();
        });

        Schema::create('building', function ($table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->string('name')->nullable();
        });

        Schema::create('zone_buildings', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('building_id');
            $table->unsignedBigInteger('buildingzone_id');
        });

        Schema::create('group', function ($table) {
            $table->bigIncrements('id');
            $table->string('group_name')->nullable();
        });

        Schema::create('class_student_groups', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('group_id');
        });

        Schema::create('timeslot_recess', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('timeslot_id');
            $table->unsignedBigInteger('day_id');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
        });

        Schema::create('lecturer_week', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('academic_session_id');
            $table->string('lecturer_week_name')->nullable();
            $table->date('lecturer_week_start_date')->nullable();
            $table->date('lecturer_week_end_date')->nullable();
        });

        Schema::create('lecturer_block_slots', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lecturer_configs_id');
            $table->integer('day_id')->nullable();
            $table->string('allday')->nullable();
            $table->string('start_time')->nullable();
            $table->string('end_time')->nullable();
        });

        Schema::create('class_activities', function ($table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
        });

        Schema::create('classes', function ($table) {
            $table->bigIncrements('id');
            $table->string('classes_name')->nullable();
            $table->string('classes_code')->nullable();
        });

        Schema::create('subject_activities', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('activity_id');
            $table->unsignedBigInteger('patern_id');
        });

        Schema::create('teaching_learnings', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('class_activity_id')->nullable();
            $table->integer('slot_require')->default(1);
            $table->integer('slot_duration')->default(60);
        });

        Schema::create('timeslot', function ($table) {
            $table->bigIncrements('id');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->integer('start_day');
            $table->integer('end_day');
            $table->integer('duration')->default(60);
        });

        Schema::create('calendar_day', function ($table) {
            $table->bigIncrements('id');
            $table->string('name');
        });

        Schema::create('slots', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('time_slot_id');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
        });

        Schema::create('timeslot_weekends', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('weekend_id');
            $table->unsignedBigInteger('timeslot_id');
        });

        Schema::create('lecturer_configs', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lecturer_configs_id')->nullable();
            $table->unsignedBigInteger('lecturer_id');
            $table->integer('max_hour_week')->nullable();
            $table->integer('max_hour_day')->nullable();
            $table->string('backtoback')->nullable();
        });

        Schema::create('users', function ($table) {
            $table->bigIncrements('users_id');
            $table->string('name')->nullable();
        });

        Schema::create('timetable_process_statuses', function ($table) {
            $table->bigIncrements('id');
            $table->string('timetables_id', 15);
            $table->integer('total_data')->default(0);
            $table->integer('total_process')->default(0);
            $table->integer('status_process')->default(0);
            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();
            $table->unsignedBigInteger('current_data_process')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('timetable_courses', function ($table) {
            $table->bigIncrements('id');
            $table->string('timetable_id', 15);
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->unsignedBigInteger('timeslot_id')->nullable();
            $table->unsignedBigInteger('group_id')->nullable();
            $table->integer('group_capacity')->nullable();
            $table->unsignedBigInteger('lecturer_id')->nullable();
            $table->unsignedBigInteger('teaching_learning_id')->nullable();
            $table->string('prefer_start_time')->nullable();
            $table->string('prefer_end_time')->nullable();
            $table->string('prefer_day')->nullable();
            $table->string('prefer_room')->nullable();
            $table->string('block_slot')->nullable();
            $table->string('same_day')->nullable();
            $table->integer('status')->default(0);
            $table->string('reason')->nullable();
            $table->integer('priority')->default(0);
            $table->timestamps();
        });

        Schema::create('timetable_details', function ($table) {
            $table->bigIncrements('id');
            $table->string('timetables_id', 15);
            $table->unsignedBigInteger('timetable_courses_id');
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->unsignedBigInteger('group_id')->nullable();
            $table->unsignedBigInteger('day_id')->nullable();
            $table->unsignedBigInteger('slot_id')->nullable();
            $table->unsignedBigInteger('room_id')->nullable();
            $table->unsignedBigInteger('lecturer_id')->nullable();
            $table->unsignedBigInteger('class_activity_id')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->date('slot_date')->nullable();
            $table->timestamps();
        });

        Schema::create('timetable_audits', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('timetable_courses_id');
            $table->integer('validation_types_id');
            $table->text('remark');
            $table->string('isConflict', 1);
            $table->timestamps();
        });

        DB::table('timetables')->insert([
            'timetables_id' => self::TIMETABLE_ID,
            'name' => 'Generation failure test',
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-31',
        ]);

        DB::table('subject')->insert([
            'id' => 9901,
            'subject_name' => 'Failure Subject',
            'subject_code' => 'SUB901',
        ]);

        DB::table('classes')->insert([
            'id' => 9901,
            'classes_name' => 'Class 1A',
            'classes_code' => '1A',
        ]);

        DB::table('subject_activities')->insert([
            'id' => 9901,
            'subject_id' => 9901,
            'activity_id' => 9901,
            'patern_id' => 1,
        ]);

        DB::table('teaching_learnings')->insert([
            'id' => 9901,
            'class_activity_id' => 9901,
            'slot_require' => 1,
            'slot_duration' => 60,
        ]);

        DB::table('timeslot')->insert([
            'id' => 9901,
            'start_day' => 9901,
            'end_day' => 9901,
            'duration' => 60,
        ]);

        DB::table('calendar_day')->insert([
            'id' => 9901,
            'name' => 'Monday',
        ]);

        DB::table('timetable_courses')->insert([
            'timetable_id' => self::TIMETABLE_ID,
            'subject_id' => 9901,
            'timeslot_id' => 9901,
            'group_id' => 9901,
            'group_capacity' => 30,
            'lecturer_id' => 9901,
            'teaching_learning_id' => 9901,
            'same_day' => 'Y',
            'status' => 0,
            'priority' => 1,
        ]);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('lecturer_block_slots');
        Schema::dropIfExists('lecturer_week');
        Schema::dropIfExists('timeslot_recess');
        Schema::dropIfExists('class_student_groups');
        Schema::dropIfExists('group');
        Schema::dropIfExists('zone_buildings');
        Schema::dropIfExists('building');
        Schema::dropIfExists('timetable_audits');
        Schema::dropIfExists('timetable_details');
        Schema::dropIfExists('timetable_courses');
        Schema::dropIfExists('timetable_process_statuses');
        Schema::dropIfExists('users');
        Schema::dropIfExists('lecturer_configs');
        Schema::dropIfExists('timeslot_weekends');
        Schema::dropIfExists('slots');
        Schema::dropIfExists('calendar_day');
        Schema::dropIfExists('timeslot');
        Schema::dropIfExists('teaching_learnings');
        Schema::dropIfExists('subject_activities');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('class_activities');
        Schema::dropIfExists('subject');
        Schema::dropIfExists('timetable_spaces');
        Schema::dropIfExists('class_room_suitabilities');
        Schema::dropIfExists('room_suitabilities');
        Schema::dropIfExists('room');
        Schema::dropIfExists('timetables');

        parent::tearDown();
    }

    public function test_streaming_generate_failure_done_event_reports_error_details_and_zero_summary(): void
    {
        $this->withoutMiddleware();
        DB::table('timetable_courses')->where('timetable_id', self::TIMETABLE_ID)->delete();

        $response = $this->post(route('timetable.generate'), [
            'id' => encrypt(self::TIMETABLE_ID),
            'stream' => '1',
        ]);

        $response->assertOk();
        $done = collect(explode("\n", trim($response->streamedContent())))
            ->map(fn ($line) => json_decode($line, true))
            ->firstWhere('type', 'done');

        $this->assertNotNull($done);
        $this->assertFalse($done['success']);
        $this->assertSame(
            'Generation failed: this timetable has no classes. Add classes before generating.',
            $done['remark']
        );
        $this->assertSame([
            'total' => 0,
            'processed' => 0,
            'successful' => 0,
            'unsuccessful' => 0,
            'already_scheduled' => false,
            'reasons' => [],
            'unscheduled' => [],
        ], $done['summary']);
    }

    public function test_summary_does_not_count_already_scheduled_classes_as_successful(): void
    {
        $this->withoutMiddleware();
        DB::table('timetable_courses')->insert([
            'timetable_id' => self::TIMETABLE_ID,
            'subject_id' => 9901,
            'timeslot_id' => 9901,
            'group_id' => 9901,
            'group_capacity' => 30,
            'lecturer_id' => 9901,
            'teaching_learning_id' => 9901,
            'same_day' => 'Y',
            'status' => 1,
            'priority' => 1,
        ]);

        $response = $this->post(route('timetable.generate'), [
            'id' => encrypt(self::TIMETABLE_ID),
        ]);

        $response->assertOk();
        $response->assertExactJson([
            'success' => true,
            'remark' => 'Successfully generate timetable',
            'summary' => [
                'total' => 2,
                'processed' => 1,
                'successful' => 0,
                'unsuccessful' => 1,
                'already_scheduled' => false,
                'reasons' => [
                    ['reason' => 'No Slot Found', 'count' => 1],
                ],
                'unscheduled' => [
                    [
                        'reason' => 'No Slot Found',
                        'count' => 1,
                        'names' => ['SUB901 - Class 1A'],
                    ],
                ],
            ],
        ]);
    }

    public function test_streaming_exception_done_event_reports_error_details_and_zero_summary(): void
    {
        $this->withoutMiddleware();

        $response = $this->post(route('timetable.generate'), [
            'id' => 'not-a-valid-id',
            'stream' => '1',
        ]);

        $response->assertOk();
        $done = collect(explode("\n", trim($response->streamedContent())))
            ->map(fn ($line) => json_decode($line, true))
            ->firstWhere('type', 'done');

        $this->assertNotNull($done);
        $this->assertFalse($done['success']);
        $this->assertNotEmpty($done['remark']);
        $this->assertSame([$done['remark']], $done['errors']);
        $this->assertSame([
            'total' => 0,
            'processed' => 0,
            'successful' => 0,
            'unsuccessful' => 0,
            'already_scheduled' => false,
            'reasons' => [],
            'unscheduled' => [],
        ], $done['summary']);
    }

    public function test_generate_fails_when_attempted_class_cannot_be_scheduled(): void
    {
        $this->withoutMiddleware();

        $response = $this->post(route('timetable.generate'), [
            'id' => encrypt(self::TIMETABLE_ID),
        ]);

        $response->assertOk();
        $response->assertExactJson([
            'success' => false,
            'remark' => 'Generation failed: 0 of 1 classes were scheduled. Reasons: No Slot Found (1)',
            'summary' => [
                'total' => 1,
                'processed' => 1,
                'successful' => 0,
                'unsuccessful' => 1,
                'already_scheduled' => false,
                'reasons' => [
                    ['reason' => 'No Slot Found', 'count' => 1],
                ],
                'unscheduled' => [
                    [
                        'reason' => 'No Slot Found',
                        'count' => 1,
                        'names' => ['SUB901 - Class 1A'],
                    ],
                ],
            ],
        ]);

        $course = DB::table('timetable_courses')->first();
        $this->assertSame(0, (int) $course->status);
        $this->assertSame('No Slot Found', $course->reason);

        $this->assertSame(
            3,
            (int) DB::table('timetable_process_statuses')->value('status_process')
        );
    }

    public function test_retry_counts_only_newly_scheduled_classes_and_keeps_existing_slots(): void
    {
        $this->withoutMiddleware();
        $timetableId = 'TTTEST000000005';

        $user = new \App\User();
        $user->users_id = 'USTEST000000002';
        $this->actingAs($user);

        DB::table('timetables')->insert([
            'timetables_id' => $timetableId,
            'name' => 'Partial retry test',
            'academicsession_id' => 9911,
            'start_date' => '2026-12-21',
            'end_date' => '2026-12-21',
        ]);

        DB::table('lecturer_week')->insert([
            'id' => 9911,
            'academic_session_id' => 9911,
            'lecturer_week_name' => 'Week 1',
            'lecturer_week_start_date' => '2026-12-21',
            'lecturer_week_end_date' => '2026-12-21',
        ]);

        DB::table('calendar_day')->insert([
            'id' => 1,
            'name' => 'Monday',
        ]);

        DB::table('timeslot')->insert([
            'id' => 9911,
            'start_day' => 1,
            'end_day' => 1,
            'duration' => 60,
        ]);

        DB::table('slots')->insert([
            'id' => 9911,
            'time_slot_id' => 9911,
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
        ]);

        DB::table('room')->insert([
            [
                'id' => 9911,
                'code' => 'R911',
                'name' => 'Room 911',
                'isActive' => 'Y',
                'capacity' => 30,
            ],
            [
                'id' => 9912,
                'code' => 'R912',
                'name' => 'Room 912',
                'isActive' => 'Y',
                'capacity' => 30,
            ],
        ]);

        DB::table('room_suitabilities')->insert([
            ['room_id' => 9911, 'suitability_id' => 9911],
            ['room_id' => 9912, 'suitability_id' => 9912],
        ]);

        DB::table('class_room_suitabilities')->insert([
            ['classes_id' => 9911, 'suitabilities_id' => 9911],
            ['classes_id' => 9912, 'suitabilities_id' => 9912],
        ]);

        DB::table('timetable_spaces')->insert([
            ['timetables_id' => $timetableId, 'room_id' => 9911],
            ['timetables_id' => $timetableId, 'room_id' => 9912],
        ]);

        DB::table('subject')->insert([
            ['id' => 9911, 'subject_name' => 'Subject A', 'subject_code' => 'SUB911'],
            ['id' => 9912, 'subject_name' => 'Subject B', 'subject_code' => 'SUB912'],
        ]);

        DB::table('classes')->insert([
            ['id' => 9911, 'classes_name' => 'Class 1A', 'classes_code' => '1A'],
            ['id' => 9912, 'classes_name' => 'Class 1B', 'classes_code' => '1B'],
        ]);

        DB::table('class_activities')->insert([
            ['id' => 9911, 'name' => 'Lecture'],
            ['id' => 9912, 'name' => 'Lecture'],
        ]);

        DB::table('teaching_learnings')->insert([
            ['id' => 9911, 'class_activity_id' => 9911, 'slot_require' => 1, 'slot_duration' => 60],
            ['id' => 9912, 'class_activity_id' => 9912, 'slot_require' => 1, 'slot_duration' => 60],
        ]);

        DB::table('subject_activities')->insert([
            ['id' => 9911, 'subject_id' => 9911, 'activity_id' => 9911, 'patern_id' => 2],
            ['id' => 9912, 'subject_id' => 9912, 'activity_id' => 9912, 'patern_id' => 2],
        ]);

        DB::table('timetable_courses')->insert([
            'timetable_id' => $timetableId,
            'subject_id' => 9911,
            'timeslot_id' => 9911,
            'group_id' => 9911,
            'group_capacity' => 30,
            'lecturer_id' => 9911,
            'teaching_learning_id' => 9911,
            'status' => 0,
            'priority' => 1,
        ]);

        $pendingCourseId = DB::table('timetable_courses')->insertGetId([
            'timetable_id' => $timetableId,
            'subject_id' => 9912,
            'timeslot_id' => 9911,
            'group_id' => 9912,
            'group_capacity' => 30,
            'lecturer_id' => 9912,
            'teaching_learning_id' => 9912,
            'prefer_start_time' => '13:00:00',
            'prefer_end_time' => '14:00:00',
            'status' => 0,
            'priority' => 1,
        ]);

        $response = $this->post(route('timetable.generate'), [
            'id' => encrypt($timetableId),
        ]);

        $response->assertOk();
        $response->assertExactJson([
            'success' => true,
            'remark' => 'Successfully generate timetable',
            'summary' => [
                'total' => 2,
                'processed' => 2,
                'successful' => 1,
                'unsuccessful' => 1,
                'already_scheduled' => false,
                'reasons' => [
                    ['reason' => 'No preferred time', 'count' => 1],
                ],
                'unscheduled' => [
                    [
                        'reason' => 'No preferred time',
                        'count' => 1,
                        'names' => ['SUB912 - Class 1B'],
                    ],
                ],
            ],
        ]);

        $existingDetail = DB::table('timetable_details')
            ->where('timetables_id', $timetableId)
            ->first();
        $this->assertNotNull($existingDetail);
        $this->assertSame('2026-12-21', $existingDetail->slot_date);
        $this->assertSame(0, (int) DB::table('timetable_courses')->where('id', $pendingCourseId)->value('status'));

        DB::table('timetable_courses')
            ->where('id', $pendingCourseId)
            ->update(['prefer_start_time' => null, 'prefer_end_time' => null]);

        $response = $this->post(route('timetable.generate'), [
            'id' => encrypt($timetableId),
            'retry' => '1',
        ]);

        $response->assertOk();
        $response->assertExactJson([
            'success' => true,
            'remark' => 'Successfully generate timetable',
            'summary' => [
                'total' => 2,
                'processed' => 1,
                'successful' => 1,
                'unsuccessful' => 0,
                'already_scheduled' => false,
                'reasons' => [],
                'unscheduled' => [],
            ],
        ]);

        $details = DB::table('timetable_details')->where('timetables_id', $timetableId)->get();
        $this->assertCount(2, $details);
        $this->assertTrue($details->contains('id', $existingDetail->id));
        $this->assertSame(
            2,
            DB::table('timetable_courses')
                ->where('timetable_id', $timetableId)
                ->where('status', 1)
                ->count()
        );
    }
}
