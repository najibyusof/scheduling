<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TimetableRegenerateDetailsReplacementTest extends TestCase
{
    private const TIMETABLE_ID = 'TTTEST000000002';
    private const OTHER_TIMETABLE_ID = 'TTTEST000000003';

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('timetables', function ($table) {
            $table->string('timetables_id', 15)->primary();
            $table->string('name', 50);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
        });

        Schema::create('room', function ($table) {
            $table->bigIncrements('id');
        });

        Schema::create('timetable_spaces', function ($table) {
            $table->bigIncrements('id');
            $table->string('timetables_id', 15);
            $table->unsignedBigInteger('room_id');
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
            $table->unsignedBigInteger('group_id')->nullable();
            $table->integer('status')->default(0);
            $table->string('reason')->nullable();
            $table->integer('priority')->default(0);
            $table->string('prefer_start_time')->nullable();
            $table->string('prefer_end_time')->nullable();
            $table->string('prefer_day')->nullable();
            $table->timestamps();
        });

        Schema::create('subject', function ($table) {
            $table->bigIncrements('id');
            $table->string('subject_code')->nullable();
            $table->string('subject_name')->nullable();
        });

        Schema::create('classes', function ($table) {
            $table->bigIncrements('id');
            $table->string('classes_name')->nullable();
            $table->string('classes_code')->nullable();
        });

        Schema::create('timetable_details', function ($table) {
            $table->bigIncrements('id');
            $table->string('timetables_id', 15);
            $table->unsignedBigInteger('timetable_courses_id');
            $table->date('slot_date')->nullable();
            $table->timestamps();
        });

        DB::table('timetables')->insert([
            [
                'timetables_id' => self::TIMETABLE_ID,
                'name' => 'Regenerate details test',
                'start_date' => '2026-12-20',
                'end_date' => '2026-12-31',
            ],
            [
                'timetables_id' => self::OTHER_TIMETABLE_ID,
                'name' => 'Other timetable',
                'start_date' => '2026-12-20',
                'end_date' => '2026-12-31',
            ],
        ]);

        // A pending course enters the regeneration branch. Priority 0 is
        // outside the 1..20 generation loop, so the test stops after the old
        // details are cleared and all courses are reset.
        DB::table('subject')->insert([
            'id' => 10,
            'subject_code' => 'CS101',
            'subject_name' => 'Computer Science',
        ]);

        DB::table('classes')->insert([
            'id' => 20,
            'classes_name' => 'Class 1A',
            'classes_code' => '1A',
        ]);

        DB::table('timetable_courses')->insert([
            'timetable_id' => self::TIMETABLE_ID,
            'subject_id' => 10,
            'group_id' => 20,
            'status' => 0,
            'reason' => null,
            'priority' => 0,
        ]);

        $courseId = DB::table('timetable_courses')->insertGetId([
            'timetable_id' => self::TIMETABLE_ID,
            'status' => 1,
            'reason' => 'Old reason',
            'priority' => 0,
        ]);

        DB::table('timetable_details')->insert([
            [
                'timetables_id' => self::TIMETABLE_ID,
                'timetable_courses_id' => $courseId,
                'slot_date' => '2026-12-21',
            ],
            [
                'timetables_id' => self::TIMETABLE_ID,
                'timetable_courses_id' => $courseId,
                'slot_date' => '2026-12-22',
            ],
            [
                'timetables_id' => self::OTHER_TIMETABLE_ID,
                'timetable_courses_id' => 999,
                'slot_date' => '2026-12-21',
            ],
        ]);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('timetable_details');
        Schema::dropIfExists('timetable_courses');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('subject');
        Schema::dropIfExists('timetable_process_statuses');
        Schema::dropIfExists('timetable_spaces');
        Schema::dropIfExists('room');
        Schema::dropIfExists('timetables');

        parent::tearDown();
    }

    public function test_retry_keeps_existing_details_and_scheduled_courses(): void
    {
        $this->withoutMiddleware();

        $response = $this->post(route('timetable.generate'), [
            'id' => encrypt(self::TIMETABLE_ID),
            'retry' => '1',
        ]);

        $response->assertOk();
        $response->assertExactJson([
            'success' => true,
            'remark' => 'Successfully generate timetable',
            'summary' => [
                'total' => 2,
                'processed' => 0,
                'successful' => 0,
                'unsuccessful' => 1,
                'already_scheduled' => false,
                'reasons' => [],
                'unscheduled' => [
                    [
                        'reason' => 'No reason recorded',
                        'count' => 1,
                        'names' => ['CS101 - Class 1A'],
                    ],
                ],
            ],
        ]);

        $this->assertSame(
            2,
            DB::table('timetable_details')->where('timetables_id', self::TIMETABLE_ID)->count()
        );
        $courses = DB::table('timetable_courses')
            ->where('timetable_id', self::TIMETABLE_ID)
            ->orderBy('id')
            ->get();
        $this->assertSame(0, (int) $courses[0]->status);
        $this->assertSame(1, (int) $courses[1]->status);
    }

    public function test_regenerate_removes_old_timetable_details_and_resets_courses(): void
    {
        $this->withoutMiddleware();

        $response = $this->post(route('timetable.generate'), [
            'id' => encrypt(self::TIMETABLE_ID),
        ]);

        $response->assertOk();
        $response->assertExactJson([
            'success' => true,
            'remark' => 'Successfully generate timetable',
            'summary' => [
                'total' => 2,
                'processed' => 0,
                'successful' => 0,
                'unsuccessful' => 2,
                'already_scheduled' => false,
                'reasons' => [],
                'unscheduled' => [
                    [
                        'reason' => 'No reason recorded',
                        'count' => 2,
                        'names' => ['CS101 - Class 1A', 'Class #2'],
                    ],
                ],
            ],
        ]);

        $this->assertSame(
            0,
            DB::table('timetable_details')->where('timetables_id', self::TIMETABLE_ID)->count(),
            'Old timetable_details rows for this timetable must be removed on regeneration.'
        );

        $courses = DB::table('timetable_courses')
            ->where('timetable_id', self::TIMETABLE_ID)
            ->orderBy('id')
            ->get();

        $this->assertCount(2, $courses);
        $this->assertSame(0, (int) $courses[0]->status);
        $this->assertSame(0, (int) $courses[1]->status);
        $this->assertNull($courses[1]->reason);

        $this->assertSame(
            1,
            DB::table('timetable_details')->where('timetables_id', self::OTHER_TIMETABLE_ID)->count(),
            'Regeneration must not delete timetable_details from another timetable.'
        );
    }
}
