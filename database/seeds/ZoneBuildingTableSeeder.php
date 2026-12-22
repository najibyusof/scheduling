<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ZoneBuildingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');
        $buildings = DB::table('building')->orderBy('id')->get();

        if ($buildings->isEmpty()) {
            return;
        }

        $zoneId = DB::table('building_zones')->where('code', 'BZ2')->value('id');

        if (!$zoneId) {
            $zoneId = DB::table('building_zones')->insertGetId([
                'code' => 'BZ2',
                'campus_id' => 2,
                'faculty_id' => 1,
                'name' => 'Kampus Dengkil Building Zone',
                'description' => 'Kampus Dengkil Building Zone',
                'isActive' => 'Y',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach ($buildings as $building) {
            DB::table('zone_buildings')->updateOrInsert(
                [
                    'buildingzone_id' => $zoneId,
                    'building_id' => $building->id,
                ],
                [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
