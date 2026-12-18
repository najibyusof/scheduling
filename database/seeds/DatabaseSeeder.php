<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(ModelsTableSeeder::class);
        $this->call(CountryTableSeeder::class);
        $this->call(StateTableSeeder::class);
        $this->call(CampusTableSeeder::class);
        $this->call(UsersTableSeeder::class);
        $this->call(CalendarDayTableSeeder::class);
        $this->call(StudyModeTableSeeder::class);
        $this->call(ValidationTypeTableSeeder::class);
        $this->call(SemesterTableSeeder::class);
        $this->call(PaternTableSeeder::class);
        $this->call(HolidayTableSeeder::class);
        $this->call(ClassActivityTableSeeder::class);
        $this->call(SuitabilityTableSeeder::class);
        $this->call(StatusTableSeeder::class);
        $this->call(FacultyTableSeeder::class);
        $this->call(BuildingTableSeeder::class);
        $this->call(LevelTableSeeder::class);
        $this->call(AcademicSessionGroupTableSeeder::class);
        $this->call(ProgramTableSeeder::class);
        $this->call(YearTableSeeder::class);
        $this->call(StudentGroupStatusTableSeeder::class);
        $this->call(EducatorTableSeeder::class);
        $this->call(GroupTableSeeder::class);
        $this->call(LecturerTrackPresettingTableSeeder::class);

        // Optional
        // $this->call(RoomTableSeeder::class);
        // $this->call(RoomSuitabilityTableSeeder::class);
        // $this->call(SubjectTableSeeder::class);
        // $this->call(SubjectLecturerSeeder::class);
        // $this->call(StudyPlansTableSeeder::class);
        // $this->call(TeachingLearningTableSeeder::class);
        $this->call(LectureConfigTableSeeder::class);
        // $this->call(LectureConfigActivityTableSeeder::class);
        // $this->call(TimeslotTableSeeder::class);
        // $this->call(TimeslotRecessTableSeeder::class);
        // $this->call(TimeslotWeekendTableSeeder::class);
        // $this->call(ExamPaperSeeder::class);
        // $this->call(AcademicSessionTableSeeder::class);
        // $this->call(ClassTableSeeder::class);
        // $this->call(GroupTableSeeder::class);

    }
}
