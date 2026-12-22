<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(ModelsTableSeeder::class);
        $this->call(CountryTableSeeder::class);
        $this->call(StateTableSeeder::class);
        $this->call(CampusTableSeeder::class);
        $this->call(ZoneTableSeeder::class);
        $this->call(FacultyTableSeeder::class);
        $this->call(UsersTableSeeder::class);
        $this->call(CalendarDayTableSeeder::class);
        $this->call(StudyModeTableSeeder::class);
        $this->call(EventOwnerTableSeeder::class);
        $this->call(ActivityTypeTableSeeder::class);
        $this->call(ValidationTypeTableSeeder::class);
        $this->call(SemesterTableSeeder::class);
        $this->call(PaternTableSeeder::class);
        $this->call(HolidayTableSeeder::class);
        $this->call(ClassActivityTableSeeder::class);
        $this->call(SuitabilityTableSeeder::class);
        $this->call(StatusTableSeeder::class);
        $this->call(BuildingTableSeeder::class);
        $this->call(ZoneBuildingTableSeeder::class);
        $this->call(LevelTableSeeder::class);
        $this->call(AcademicSessionGroupTableSeeder::class);
        $this->call(ProgramTableSeeder::class);
        $this->call(YearTableSeeder::class);
        $this->call(StudentGroupStatusTableSeeder::class);
        $this->call(EducatorTableSeeder::class);
        $this->call(LecturerTrackPresettingTableSeeder::class);
        $this->call(LecturerTrackTableSeeder::class);

        $this->call(RoomTypeTableSeeder::class);
        $this->call(RoomTableSeeder::class);
        $this->call(CombineRoomTableSeeder::class);
        $this->call(RoomSuitabilityTableSeeder::class);
        $this->call(TeachingLearningTableSeeder::class);
        $this->call(SubjectTableSeeder::class);
        $this->call(StudyPlansTableSeeder::class);
        $this->call(LectureConfigTableSeeder::class);
        $this->call(LectureConfigActivityTableSeeder::class);
        $this->call(LecturerSubjectTableSeeder::class);
        $this->call(TimeslotTableSeeder::class);
        $this->call(TimeslotRecessTableSeeder::class);
        $this->call(TimeslotWeekendTableSeeder::class);
        $this->call(SlotsTableSeeder::class);
        $this->call(ExamPaperSeeder::class);
        $this->call(AcademicSessionTableSeeder::class);
        $this->call(AcademicCalendarTableSeeder::class);
        $this->call(AbsentReasonTableSeeder::class);
        $this->call(ApprovalRoleTableSeeder::class);
        $this->call(ConstraintTypeTableSeeder::class);
        $this->call(ConstraintTableSeeder::class);
        $this->call(DomainTableSeeder::class);
        $this->call(EducatorDirectoryTableSeeder::class);
        $this->call(ExamTimeSlotTableSeeder::class);
        $this->call(CalendarHolidayTableSeeder::class);
        $this->call(BatchTableSeeder::class);
        $this->call(LecturerWeekTableSeeder::class);
        $this->call(ClassTableSeeder::class);
        $this->call(GroupTableSeeder::class);
        $this->call(ClassConstraintTableSeeder::class);
        $this->call(ClassLecturerSeeder::class);
        $this->call(ClassStudentGroupSeeder::class);
        $this->call(ClassRoomSuitabilitySeeder::class);
        $this->call(LecturerBlockSlotSeeder::class);
    }
}
