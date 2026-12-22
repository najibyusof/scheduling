<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\TimetableController;
use App\Model\Slot;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use ReflectionMethod;
use RuntimeException;
use Tests\TestCase;

class TimetableSlotOverflowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('slots', function ($table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('time_slot_id');
            $table->string('start_time');
            $table->string('end_time');
            $table->char('isActive', 1)->default('Y');
        });

        for ($group = 1; $group <= 2; $group++) {
            for ($index = 0; $index < 20; $index++) {
                $start = 8 * 3600 + $index * 1800;
                DB::table('slots')->insert([
                    'id' => (($group - 1) * 20) + $index + 1,
                    'time_slot_id' => $group,
                    'start_time' => gmdate('H:i:s', $start),
                    'end_time' => gmdate('H:i:s', $start + 1800),
                    'isActive' => 'Y',
                ]);
            }
        }
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('slots');

        parent::tearDown();
    }

    public function test_start_slots_without_enough_room_in_same_group_are_skipped(): void
    {
        $slots = Slot::where('time_slot_id', 1)->orderBy('id')->get();

        $twoSlotStarts = $this->invokePrivate('filterValidStartSlots', $slots, 1, 2)
            ->pluck('id')
            ->all();

        $this->assertSame(range(1, 19), $twoSlotStarts);
        $this->assertNotContains(20, $twoSlotStarts, 'Slot 20 must be skipped because slot 21 is in another time-slot group.');

        $singleSlotStarts = $this->invokePrivate('filterValidStartSlots', $slots, 1, 1)
            ->pluck('id')
            ->all();

        $this->assertContains(20, $singleSlotStarts, 'A one-slot class can still use slot 20 in its own time-slot group.');
    }

    public function test_build_detail_rows_blocks_slot_21_overflow(): void
    {
        $class = (object) [
            'id' => 1,
            'timeslot_id' => 1,
            'subject_id' => 1,
            'group_id' => 1,
            'timetable_id' => 'TTTEST000000001',
        ];
        $processDate = Carbon::parse('2026-12-21');

        $rows = $this->invokePrivate(
            'buildDetailRows',
            $class,
            2,
            4,
            19,
            1,
            1,
            $processDate,
            1,
            'US00000000001',
            '2026-12-21 00:00:00'
        );

        $this->assertSame([19, 20], array_column($rows, 'slot_id'));

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Slot range 20 to 21 does not fit in time slot group 1.');

        $this->invokePrivate(
            'buildDetailRows',
            $class,
            2,
            4,
            20,
            1,
            1,
            $processDate,
            1,
            'US00000000001',
            '2026-12-21 00:00:00'
        );
    }

    private function invokePrivate(string $method, ...$arguments)
    {
        $reflection = new ReflectionMethod(TimetableController::class, $method);
        $reflection->setAccessible(true);

        return $reflection->invoke(new TimetableController(), ...$arguments);
    }
}
