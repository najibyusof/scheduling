<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DomainTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');

        DB::table('domain')->insertOrIgnore([
            [
                'id' => 1,
                'domain_name' => 'ACADEMIC',
                'domain_description' => 'Academic scheduling domain',
                'parent_domain_id' => null,
                'created_at' => $now,
                'updated_at' => $now,
                'isActive' => 'Y',
            ],
            [
                'id' => 2,
                'domain_name' => 'STUDENT',
                'domain_description' => 'Student records domain',
                'parent_domain_id' => null,
                'created_at' => $now,
                'updated_at' => $now,
                'isActive' => 'Y',
            ],
            [
                'id' => 3,
                'domain_name' => 'TIMETABLE',
                'domain_description' => 'Timetable planning domain',
                'parent_domain_id' => null,
                'created_at' => $now,
                'updated_at' => $now,
                'isActive' => 'Y',
            ],
            [
                'id' => 4,
                'domain_name' => 'ADMINISTRATION',
                'domain_description' => 'Administration domain',
                'parent_domain_id' => null,
                'created_at' => $now,
                'updated_at' => $now,
                'isActive' => 'Y',
            ],
            [
                'id' => 5,
                'domain_name' => 'CURRICULUM',
                'domain_description' => 'Curriculum and course planning',
                'parent_domain_id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
                'isActive' => 'Y',
            ],
        ]);
    }
}
