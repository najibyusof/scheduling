<?php

use Illuminate\Database\Seeder;
use App\Model\StudentGroupStatus;

class StudentGroupStatusTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $sg = StudentGroupStatus::updateOrCreate(
            ['group_status_code'=>'FT'],
            ['group_status_name'=>'First Timer']
        );

        $sg = StudentGroupStatus::updateOrCreate(
            ['group_status_code'=>'RP'],
            ['group_status_name'=>'Repeater']
        );

        $sg = StudentGroupStatus::updateOrCreate(
            ['group_status_code'=>'BH'],
            ['group_status_name'=>'Both']
        );
    }
}
