<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShahAlamTimetableSeeder extends Seeder
{
    private const CAMPUS_ID = 1;
    private const ZONE_ID = 1;
    private const FACULTY_ID = 1;
    private const SESSION_ID = 1;
    private const STUDY_MODE_ID = 1;
    private const TEACHING_LEARNING_ID = 1;
    private const ROOM_CAPACITY = 30;
    private const CLASSES_PER_SUBJECT = 2;
    private const SUBJECT_LIMIT = 10;
    private const SUITABILITY_IDS = [1, 2];

    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');

        $campus = DB::table('campus')->where('id', self::CAMPUS_ID)->first();
        if (!$campus) {
            throw new \RuntimeException('Campus id '.self::CAMPUS_ID.' (Kampus Shah Alam) does not exist.');
        }
        $zone = DB::table('zone')->where('id', self::ZONE_ID)->first();
        if (!$zone) {
            throw new \RuntimeException('Zone id '.self::ZONE_ID.' does not exist.');
        }
        $session = DB::table('academic_session')->where('id', self::SESSION_ID)->first();
        if (!$session) {
            throw new \RuntimeException('Academic session id '.self::SESSION_ID.' does not exist.');
        }
        $studyMode = DB::table('study_modes')->where('id', self::STUDY_MODE_ID)->first();
        if (!$studyMode) {
            throw new \RuntimeException('Study mode id '.self::STUDY_MODE_ID.' does not exist.');
        }
        $teachingLearning = DB::table('teaching_learnings')->where('id', self::TEACHING_LEARNING_ID)->first();
        if (!$teachingLearning) {
            throw new \RuntimeException('Teaching learning id '.self::TEACHING_LEARNING_ID.' does not exist.');
        }
        foreach (self::SUITABILITY_IDS as $suitabilityId) {
            if (!DB::table('suitability')->where('id', $suitabilityId)->exists()) {
                throw new \RuntimeException('Suitability id '.$suitabilityId.' does not exist.');
            }
        }
        $subjects = DB::table('subject')
            ->where('faculty_id', self::FACULTY_ID)
            ->where('isActive', 'Y')
            ->orderBy('id')
            ->limit(self::SUBJECT_LIMIT)
            ->get();
        if ($subjects->isEmpty()) {
            throw new \RuntimeException('No active subjects found for faculty id '.self::FACULTY_ID.'.');
        }

        $this->seedZoneCampus($now);
        $this->seedTimeslots($now);
        $this->seedRooms($now);
        $this->seedClasses($subjects, $now);

        if ($this->command) {
            $this->command->info('Shah Alam master data seeded: timeslots, rooms and classes.');
        }
    }

    private function seedZoneCampus($now)
    {
        $exists = DB::table('zone_campuses')
            ->where('campus_id', self::CAMPUS_ID)
            ->where('zone_id', self::ZONE_ID)
            ->exists();
        if (!$exists) {
            DB::table('zone_campuses')->insert([
                'campus_id' => self::CAMPUS_ID,
                'zone_id' => self::ZONE_ID,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function seedTimeslots($now)
    {
        $modes = DB::table('study_modes')->where('isActive', 'Y')->orderBy('id')->get();
        foreach ($modes as $mode) {
            $timeslot = DB::table('timeslot')
                ->where('campus_id', self::CAMPUS_ID)
                ->where('study_mode_id', $mode->id)
                ->first();

            if (!$timeslot) {
                $id = DB::table('timeslot')->insertGetId([
                    'study_mode_id' => $mode->id,
                    'campus_id' => self::CAMPUS_ID,
                    'name' => 'TIME SLOT '.$mode->study_mode_name,
                    'start_time' => '08:00:00',
                    'end_time' => '18:00:00',
                    'start_day' => 1,
                    'end_day' => 5,
                    'duration' => 30,
                    'patern' => 2,
                    'isActive' => 'Y',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            } else {
                $id = $timeslot->id;
            }

            if (!DB::table('slots')->where('time_slot_id', $id)->exists()) {
                $start = Carbon::createFromFormat('H:i:s', '08:00:00');
                $end = Carbon::createFromFormat('H:i:s', '18:00:00');
                $duration = 30;
                $cursor = $start->copy();
                while ($cursor->lt($end)) {
                    $slotEnd = $cursor->copy()->addMinutes($duration);
                    if ($slotEnd->gt($end)) {
                        break;
                    }
                    DB::table('slots')->insert([
                        'time_slot_id' => $id,
                        'start_time' => $cursor->format('H:i:s'),
                        'end_time' => $slotEnd->format('H:i:s'),
                        'isActive' => 'Y',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $cursor->addMinutes($duration);
                }
            }

            for ($day = 1; $day <= 7; $day++) {
                $exists = DB::table('timeslot_recess')
                    ->where('timeslot_id', $id)
                    ->where('day_id', $day)
                    ->exists();
                if (!$exists) {
                    DB::table('timeslot_recess')->insert([
                        'timeslot_id' => $id,
                        'day_id' => $day,
                        'start_time' => '13:00:00',
                        'end_time' => '14:00:00',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            foreach ([6, 7] as $weekendId) {
                $exists = DB::table('timeslot_weekends')
                    ->where('timeslot_id', $id)
                    ->where('weekend_id', $weekendId)
                    ->exists();
                if (!$exists) {
                    DB::table('timeslot_weekends')->insert([
                        'timeslot_id' => $id,
                        'weekend_id' => $weekendId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    private function seedRooms($now)
    {
        $buildings = [
            ['code' => 'SA1', 'name' => 'Blok Shah Alam 1'],
            ['code' => 'SA2', 'name' => 'Blok Shah Alam 2'],
        ];
        $roomsPerBuilding = 6;
        $roomCounter = 1;
        $suitabilities = [];

        foreach ($buildings as $buildingData) {
            $building = DB::table('building')
                ->where('campus_id', self::CAMPUS_ID)
                ->where('code', $buildingData['code'])
                ->first();
            if (!$building) {
                $buildingId = DB::table('building')->insertGetId([
                    'code' => $buildingData['code'],
                    'name' => $buildingData['name'],
                    'description' => $buildingData['name'].' Kampus Shah Alam',
                    'zone_id' => self::ZONE_ID,
                    'campus_id' => self::CAMPUS_ID,
                    'isActive' => 'Y',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            } else {
                $buildingId = $building->id;
            }

            $levelCode = $buildingData['code'].'_A1';
            $level = DB::table('level')
                ->where('building_id', $buildingId)
                ->where('code', $levelCode)
                ->first();
            if (!$level) {
                $levelId = DB::table('level')->insertGetId([
                    'code' => $levelCode,
                    'name' => 'Aras 1',
                    'description' => 'Aras 1 '.$buildingData['name'].' Kampus Shah Alam',
                    'building_id' => $buildingId,
                    'isActive' => 'Y',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            } else {
                $levelId = $level->id;
            }

            for ($i = 1; $i <= $roomsPerBuilding; $i++) {
                $code = 'SA-R'.str_pad($roomCounter, 2, '0', STR_PAD_LEFT);
                $room = DB::table('room')
                    ->where('building_id', $buildingId)
                    ->where('code', $code)
                    ->first();
                if (!$room) {
                    $roomId = DB::table('room')->insertGetId([
                        'building_id' => $buildingId,
                        'level_id' => $levelId,
                        'code' => $code,
                        'name' => 'Shah Alam Room '.$roomCounter,
                        'description' => 'Shah Alam Room '.$roomCounter,
                        'isActive' => 'Y',
                        'availability' => 'Y',
                        'combine' => 'Y',
                        'room_type_id' => (($roomCounter - 1) % 4) + 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                } else {
                    $roomId = $room->id;
                }

                foreach (self::SUITABILITY_IDS as $suitabilityId) {
                    $exists = DB::table('room_suitabilities')
                        ->where('room_id', $roomId)
                        ->where('suitability_id', $suitabilityId)
                        ->exists();
                    if (!$exists) {
                        DB::table('room_suitabilities')->insert([
                            'room_id' => $roomId,
                            'suitability_id' => $suitabilityId,
                            'capacity' => self::ROOM_CAPACITY,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }
                }

                $suitabilities[] = $roomId;
                $roomCounter++;
            }
        }

        return $suitabilities;
    }

    private function seedClasses($subjects, $now)
    {
        $usedLecturers = DB::table('class_lecturer')->pluck('users_id')->all();
        $lecturerIds = DB::table('lecturer_configs')
            ->whereNotIn('lecturer_id', $usedLecturers)
            ->whereIn('lecturer_id', DB::table('users')->select('users_id'))
            ->distinct()
            ->orderBy('lecturer_id')
            ->pluck('lecturer_id')
            ->all();
        if (empty($lecturerIds)) {
            $lecturerIds = DB::table('lecturer_configs')
                ->distinct()
                ->orderBy('lecturer_id')
                ->pluck('lecturer_id')
                ->all();
        }
        if (empty($lecturerIds)) {
            throw new \RuntimeException('No lecturer configs found to assign to Shah Alam classes.');
        }

        $lecturerIndex = 0;
        foreach ($subjects as $subject) {
            for ($c = 1; $c <= self::CLASSES_PER_SUBJECT; $c++) {
                $className = 'Class '.$subject->subject_code.' SA'.$c;
                $classCode = 'SA'.$subject->subject_code.'C'.$c;
                $class = DB::table('classes')
                    ->where('campus_id', self::CAMPUS_ID)
                    ->where('classes_code', $classCode)
                    ->first();
                if (!$class) {
                    $classId = DB::table('classes')->insertGetId([
                        'subject_id' => $subject->id,
                        'study_mode_id' => self::STUDY_MODE_ID,
                        'classes_name' => $className,
                        'classes_code' => $classCode,
                        'classes_description' => $className.' Kampus Shah Alam',
                        'teaching_learning_id' => self::TEACHING_LEARNING_ID,
                        'frequency' => 1,
                        'capacity' => self::ROOM_CAPACITY,
                        'academicsession_id' => self::SESSION_ID,
                        'campus_id' => self::CAMPUS_ID,
                        'faculty_id' => self::FACULTY_ID,
                        'isActive' => 'Y',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                } else {
                    $classId = $class->id;
                }

                $hasConstraint = DB::table('classes_constraints')->where('class_id', $classId)->exists();
                if (!$hasConstraint) {
                    DB::table('classes_constraints')->insert([
                        'class_id' => $classId,
                        'prefer_start_time' => null,
                        'prefer_end_time' => null,
                        'prefer_day' => null,
                        'prefer_room' => null,
                        'block_slot' => 'N',
                        'same_day' => 'N',
                        'priority' => 20,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                foreach (self::SUITABILITY_IDS as $suitabilityId) {
                    $exists = DB::table('class_room_suitabilities')
                        ->where('classes_id', $classId)
                        ->where('suitabilities_id', $suitabilityId)
                        ->exists();
                    if (!$exists) {
                        DB::table('class_room_suitabilities')->insert([
                            'classes_id' => $classId,
                            'suitabilities_id' => $suitabilityId,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }
                }

                $hasLecturer = DB::table('class_lecturer')->where('classes_id', $classId)->exists();
                if (!$hasLecturer) {
                    $lecturerId = $lecturerIds[$lecturerIndex % count($lecturerIds)];
                    DB::table('class_lecturer')->insert([
                        'users_id' => $lecturerId,
                        'classes_id' => $classId,
                        'start_week' => 1,
                        'end_week' => 14,
                        'weightage' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $lecturerIndex++;
                }
            }
        }
    }
}
