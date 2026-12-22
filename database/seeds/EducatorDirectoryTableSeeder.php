<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class EducatorDirectoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');

        DB::table('educator')->insertOrIgnore([
            [
                'id' => 1,
                'educator_name' => 'LECTURER A',
                'educator_description' => 'Lecturer from the Faculty of Computer and Mathematical Sciences',
                'created_at' => $now,
                'updated_at' => $now,
                'isActive' => 'Y',
                'slim_id' => null,
            ],
            [
                'id' => 2,
                'educator_name' => 'LECTURER B',
                'educator_description' => 'Lecturer from the Faculty of Business and Management',
                'created_at' => $now,
                'updated_at' => $now,
                'isActive' => 'Y',
                'slim_id' => null,
            ],
            [
                'id' => 3,
                'educator_name' => 'LECTURER C',
                'educator_description' => 'Lecturer from the Faculty of Engineering',
                'created_at' => $now,
                'updated_at' => $now,
                'isActive' => 'Y',
                'slim_id' => null,
            ],
            [
                'id' => 4,
                'educator_name' => 'LECTURER D',
                'educator_description' => 'Lecturer from the Faculty of Administrative Science',
                'created_at' => $now,
                'updated_at' => $now,
                'isActive' => 'Y',
                'slim_id' => null,
            ],
        ]);
    }
}
