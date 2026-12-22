<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TimetableGenerateEmptyPendingTest extends TestCase
{
    private const TIMETABLE_ID = 'TTTEST000000001';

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

        DB::table('timetables')->insert([
            'timetables_id' => self::TIMETABLE_ID,
            'name' => 'Empty pending courses test',
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-31',
        ]);

        DB::table('timetable_courses')->insert([
            'timetable_id' => self::TIMETABLE_ID,
            'status' => 1,
        ]);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('timetable_courses');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('subject');
        Schema::dropIfExists('timetable_process_statuses');
        Schema::dropIfExists('timetable_spaces');
        Schema::dropIfExists('room');
        Schema::dropIfExists('timetables');

        parent::tearDown();
    }

    public function test_non_stream_generate_with_no_pending_courses_returns_success(): void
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
                'total' => 1,
                'processed' => 0,
                'successful' => 1,
                'unsuccessful' => 0,
                'already_scheduled' => true,
                'reasons' => [],
                'unscheduled' => [],
            ],
        ]);
        $response->assertSessionHas('successStatus', 'Successfully generate timetable');
    }

    public function test_stream_generate_with_no_pending_courses_returns_success(): void
    {
        $this->withoutMiddleware();

        $response = $this->post(route('timetable.generate'), [
            'id' => encrypt(self::TIMETABLE_ID),
            'stream' => '1',
        ]);

        $response->assertOk();

        $lines = array_values(array_filter(array_map('trim', explode("\n", $response->streamedContent()))));

        $this->assertCount(1, $lines);
        $this->assertSame([
            'type' => 'done',
            'success' => true,
            'remark' => 'Successfully generate timetable',
            'summary' => [
                'total' => 1,
                'processed' => 0,
                'successful' => 1,
                'unsuccessful' => 0,
                'already_scheduled' => true,
                'reasons' => [],
                'unscheduled' => [],
            ],
        ], json_decode($lines[0], true));
    }
}
