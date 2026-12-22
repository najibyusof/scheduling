<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExaminationGenerateSummaryTest extends TestCase
{
    private const EXAM_ID = 'ETTEST000000005';

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('examinations', function ($table) {
            $table->string('examinations_id', 15)->primary();
            $table->string('name', 100)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedBigInteger('campus_id')->nullable();
            $table->unsignedBigInteger('exam_time_slot_id')->nullable();
            $table->timestamps();
        });

        Schema::create('campus', function ($table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->string('name')->nullable();
            $table->string('isActive')->nullable();
        });

        Schema::create('zone', function ($table) {
            $table->bigIncrements('id');
        });

        Schema::create('zone_campuses', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('campus_id');
            $table->unsignedBigInteger('zone_id');
        });

        Schema::create('building', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('campus_id');
            $table->unsignedBigInteger('zone_id');
        });

        Schema::create('room', function ($table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->string('name')->nullable();
            $table->string('isActive')->nullable();
            $table->unsignedBigInteger('building_id')->nullable();
        });

        Schema::create('exam_time_slots', function ($table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('isActive')->nullable();
        });

        Schema::create('exam_time_slot_details', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('exam_time_slots_id');
            $table->integer('day_id');
            $table->string('start_time')->nullable();
        });

        Schema::create('exam_slot_weekends', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('exam_time_slot_id');
            $table->unsignedBigInteger('weekend_id');
        });

        Schema::create('examination_courses', function ($table) {
            $table->string('examination_course_id', 15)->primary();
            $table->string('examinations_id', 15);
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->unsignedBigInteger('subject_exam_papers_id')->nullable();
            $table->integer('priority')->default(0);
            $table->string('prefer_start_time')->nullable();
            $table->date('prefer_date')->nullable();
            $table->string('prefer_room')->nullable();
            $table->integer('status')->default(0);
            $table->string('reason')->nullable();
            $table->string('invigilator')->nullable();
            $table->timestamps();
        });

        Schema::create('examination_details', function ($table) {
            $table->bigIncrements('id');
            $table->string('examinations_id', 15);
            $table->string('examination_course_id', 15);
            $table->date('slot_date');
            $table->integer('day_id');
            $table->unsignedBigInteger('slot_id');
            $table->unsignedBigInteger('room_id');
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->unsignedBigInteger('subject_exam_papers_id')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('student_subjects', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('student_id');
        });

        Schema::create('subject', function ($table) {
            $table->bigIncrements('id');
            $table->string('subject_code')->nullable();
            $table->string('subject_name')->nullable();
        });

        Schema::create('subject_exam_papers', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('paper_code')->nullable();
            $table->string('paper_name')->nullable();
        });

        DB::table('examinations')->insert([
            'examinations_id' => self::EXAM_ID,
            'name' => 'Exam summary test',
            'start_date' => '2026-12-21',
            'end_date' => '2026-12-21',
            'campus_id' => 1,
            'exam_time_slot_id' => 1,
        ]);

        DB::table('subject')->insert([
            ['id' => 1, 'subject_code' => 'SUB1', 'subject_name' => 'Subject One'],
            ['id' => 2, 'subject_code' => 'SUB2', 'subject_name' => 'Subject Two'],
            ['id' => 3, 'subject_code' => 'SUB3', 'subject_name' => 'Subject Three'],
        ]);

        DB::table('subject_exam_papers')->insert([
            ['id' => 1, 'subject_id' => 1, 'paper_code' => 'P1', 'paper_name' => 'Paper One'],
            ['id' => 2, 'subject_id' => 2, 'paper_code' => 'P2', 'paper_name' => 'Paper Two'],
            ['id' => 3, 'subject_id' => 3, 'paper_code' => 'P3', 'paper_name' => 'Paper Three'],
        ]);

        DB::table('campus')->insert([
            'id' => 1,
            'code' => 'C1',
            'name' => 'Test Campus',
            'isActive' => 'Y',
        ]);

        DB::table('zone')->insert(['id' => 1]);
        DB::table('zone_campuses')->insert([
            'id' => 1,
            'campus_id' => 1,
            'zone_id' => 1,
        ]);
        DB::table('building')->insert([
            'id' => 1,
            'campus_id' => 1,
            'zone_id' => 1,
        ]);
        DB::table('room')->insert([
            'id' => 1,
            'code' => 'R1',
            'name' => 'Test Room',
            'isActive' => 'Y',
            'building_id' => 1,
        ]);

        DB::table('exam_time_slots')->insert([
            'id' => 1,
            'name' => 'Morning',
            'isActive' => 'Y',
        ]);
        DB::table('exam_time_slot_details')->insert([
            'id' => 1,
            'exam_time_slots_id' => 1,
            'day_id' => 1,
            'start_time' => '09:00:00',
        ]);

        DB::table('examination_courses')->insert([
            [
                'examination_course_id' => 'ECTEST000000001',
                'examinations_id' => self::EXAM_ID,
                'subject_id' => 1,
                'subject_exam_papers_id' => 1,
                'priority' => 1,
                'prefer_date' => '2026-12-21',
                'status' => 0,
            ],
            [
                'examination_course_id' => 'ECTEST000000002',
                'examinations_id' => self::EXAM_ID,
                'subject_id' => 2,
                'subject_exam_papers_id' => 2,
                'priority' => 2,
                'prefer_date' => '2026-12-22',
                'status' => 0,
            ],
            [
                'examination_course_id' => 'ECTEST000000003',
                'examinations_id' => self::EXAM_ID,
                'subject_id' => 3,
                'subject_exam_papers_id' => 3,
                'priority' => 3,
                'prefer_date' => '2026-12-22',
                'status' => 0,
            ],
        ]);

        $user = new \App\User();
        $user->users_id = 'USTEST000000001';
        $this->actingAs($user);
        $this->withoutMiddleware();
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('subject_exam_papers');
        Schema::dropIfExists('subject');
        Schema::dropIfExists('student_subjects');
        Schema::dropIfExists('examination_details');
        Schema::dropIfExists('examination_courses');
        Schema::dropIfExists('exam_slot_weekends');
        Schema::dropIfExists('exam_time_slot_details');
        Schema::dropIfExists('exam_time_slots');
        Schema::dropIfExists('room');
        Schema::dropIfExists('building');
        Schema::dropIfExists('zone_campuses');
        Schema::dropIfExists('zone');
        Schema::dropIfExists('campus');
        Schema::dropIfExists('examinations');

        parent::tearDown();
    }

    public function test_generate_failure_summary_reports_errors_and_zero_counts(): void
    {
        DB::table('examination_courses')->where('examinations_id', self::EXAM_ID)->delete();

        $response = $this->post(route('examinationschedule.generate'), [
            'id' => encrypt(self::EXAM_ID),
        ]);

        $response->assertStatus(422);
        $response->assertExactJson([
            'message' => 'Cannot generate examination schedule. Please complete the required data.',
            'errors' => [
                'No exam papers found in this examination timetable. Add at least one subject with an active exam paper before generating.',
            ],
            'summary' => [
                'total' => 0,
                'processed' => 0,
                'successful' => 0,
                'unsuccessful' => 0,
                'pending' => 0,
                'retry' => false,
                'reasons' => [],
                'unscheduled' => [],
            ],
        ]);
    }

    public function test_streaming_generate_failure_done_event_reports_errors_and_zero_counts(): void
    {
        DB::table('examination_courses')->where('examinations_id', self::EXAM_ID)->delete();

        $response = $this->post(route('examinationschedule.generate'), [
            'id' => encrypt(self::EXAM_ID),
            'stream' => '1',
        ]);

        $response->assertOk();
        $done = collect(explode("\n", trim($response->streamedContent())))
            ->map(fn ($line) => json_decode($line, true))
            ->firstWhere('type', 'done');

        $this->assertNotNull($done);
        $this->assertFalse($done['success']);
        $this->assertSame('Cannot generate examination schedule. Please complete the required data.', $done['remark']);
        $this->assertSame([
            'No exam papers found in this examination timetable. Add at least one subject with an active exam paper before generating.',
        ], $done['errors']);
        $this->assertSame([
            'total' => 0,
            'processed' => 0,
            'successful' => 0,
            'unsuccessful' => 0,
            'pending' => 0,
            'retry' => false,
            'reasons' => [],
            'unscheduled' => [],
        ], $done['summary']);
    }

    public function test_streaming_exception_done_event_reports_errors_and_zero_counts(): void
    {
        $response = $this->post(route('examinationschedule.generate'), [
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
            'pending' => 0,
            'retry' => false,
            'reasons' => [],
            'unscheduled' => [],
        ], $done['summary']);
    }

    public function test_retry_processes_only_unscheduled_papers_and_keeps_scheduled_slots(): void
    {
        $this->post(route('examinationschedule.generate'), [
            'id' => encrypt(self::EXAM_ID),
        ])->assertOk();

        $detail = DB::table('examination_details')->where('examinations_id', self::EXAM_ID)->first();
        $this->assertNotNull($detail);

        $response = $this->post(route('examinationschedule.generate'), [
            'id' => encrypt(self::EXAM_ID),
            'retry' => '1',
        ]);

        $response->assertOk();
        $response->assertExactJson([
            'success' => true,
            'remark' => 'Successfully generate timetable',
            'summary' => [
                'total' => 3,
                'processed' => 2,
                'successful' => 0,
                'unsuccessful' => 2,
                'pending' => 2,
                'retry' => true,
                'reasons' => [
                    ['reason' => 'No available exam slot', 'count' => 2],
                ],
                'unscheduled' => [
                    [
                        'reason' => 'No available exam slot',
                        'count' => 2,
                        'names' => ['SUB2 - P2', 'SUB3 - P3'],
                    ],
                ],
            ],
        ]);

        $details = DB::table('examination_details')->where('examinations_id', self::EXAM_ID)->get();
        $this->assertCount(1, $details);
        $this->assertSame($detail->id, $details->first()->id);
        $this->assertSame(
            1,
            (int) DB::table('examination_courses')
                ->where('examination_course_id', 'ECTEST000000001')
                ->value('status')
        );
    }

    public function test_retry_counts_only_newly_scheduled_papers_and_keeps_existing_slots(): void
    {
        $this->post(route('examinationschedule.generate'), [
            'id' => encrypt(self::EXAM_ID),
        ])->assertOk();

        $detail = DB::table('examination_details')->where('examinations_id', self::EXAM_ID)->first();
        $this->assertNotNull($detail);

        DB::table('exam_time_slot_details')->insert([
            'id' => 2,
            'exam_time_slots_id' => 1,
            'day_id' => 1,
            'start_time' => '10:00:00',
        ]);
        DB::table('examination_courses')
            ->where('examination_course_id', 'ECTEST000000002')
            ->update(['prefer_date' => '2026-12-21']);

        $response = $this->post(route('examinationschedule.generate'), [
            'id' => encrypt(self::EXAM_ID),
            'retry' => '1',
        ]);

        $response->assertOk();
        $response->assertExactJson([
            'success' => true,
            'remark' => 'Successfully generate timetable',
            'summary' => [
                'total' => 3,
                'processed' => 2,
                'successful' => 1,
                'unsuccessful' => 1,
                'pending' => 2,
                'retry' => true,
                'reasons' => [
                    ['reason' => 'No available exam slot', 'count' => 1],
                ],
                'unscheduled' => [
                    [
                        'reason' => 'No available exam slot',
                        'count' => 1,
                        'names' => ['SUB3 - P3'],
                    ],
                ],
            ],
        ]);

        $details = DB::table('examination_details')->where('examinations_id', self::EXAM_ID)->get();
        $this->assertCount(2, $details);
        $this->assertTrue($details->contains('id', $detail->id));
        $this->assertSame(
            2,
            DB::table('examination_courses')
                ->where('examinations_id', self::EXAM_ID)
                ->where('status', 1)
                ->count()
        );
    }

    public function test_retry_streaming_progress_counts_only_pending_papers(): void
    {
        $this->post(route('examinationschedule.generate'), [
            'id' => encrypt(self::EXAM_ID),
        ])->assertOk();

        $response = $this->post(route('examinationschedule.generate'), [
            'id' => encrypt(self::EXAM_ID),
            'retry' => '1',
            'stream' => '1',
        ]);

        $response->assertOk();
        $progress = collect(explode("\n", trim($response->streamedContent())))
            ->map(fn ($line) => json_decode($line, true))
            ->filter(fn ($message) => ($message['type'] ?? null) === 'progress')
            ->values();

        $this->assertCount(3, $progress);
        $this->assertSame([0, 1, 2], $progress->pluck('total_process')->all());
        $this->assertSame([2, 2, 2], $progress->pluck('total_data')->all());

        $done = collect(explode("\n", trim($response->streamedContent())))
            ->map(fn ($line) => json_decode($line, true))
            ->firstWhere('type', 'done');

        $this->assertNotNull($done);
        $this->assertSame(3, $done['summary']['total']);
        $this->assertSame(2, $done['summary']['pending']);
        $this->assertTrue($done['summary']['retry']);
    }

    public function test_generate_summary_counts_scheduled_and_unscheduled_papers_and_reasons(): void
    {
        $response = $this->post(route('examinationschedule.generate'), [
            'id' => encrypt(self::EXAM_ID),
        ]);

        $response->assertOk();
        $response->assertExactJson([
            'success' => true,
            'remark' => 'Successfully generate timetable',
            'summary' => [
                'total' => 3,
                'processed' => 3,
                'successful' => 1,
                'unsuccessful' => 2,
                'pending' => 3,
                'retry' => false,
                'reasons' => [
                    ['reason' => 'No available exam slot', 'count' => 2],
                ],
                'unscheduled' => [
                    [
                        'reason' => 'No available exam slot',
                        'count' => 2,
                        'names' => ['SUB2 - P2', 'SUB3 - P3'],
                    ],
                ],
            ],
        ]);

        $this->assertSame(
            1,
            DB::table('examination_details')->where('examinations_id', self::EXAM_ID)->count()
        );
        $this->assertSame(
            2,
            DB::table('examination_courses')
                ->where('examinations_id', self::EXAM_ID)
                ->where('reason', 'No available exam slot')
                ->count()
        );
    }
}
