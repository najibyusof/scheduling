<?php

use Illuminate\Database\Seeder;

class YearTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        for($year=2019; $year<=2050; $year++){
            DB::table('year')->updateOrInsert(
                ['year'=>$year],
                ['year'=>$year]
            );
        }
    }
}
