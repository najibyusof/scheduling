<?php

use Illuminate\Database\Seeder;
use App\Model\Class_;
use App\Model\ClassRoomSuitabilities;

class ClassRoomSuitabilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $index = 0;

        foreach (Class_::orderBy('id')->get() as $class) {
            ClassRoomSuitabilities::firstOrCreate([
                'classes_id' => $class->id,
                'suitabilities_id' => 1,
            ]);

            // Some classes can also use TUTORIAL suitable rooms.
            if ($index % 10 === 0) {
                ClassRoomSuitabilities::firstOrCreate([
                    'classes_id' => $class->id,
                    'suitabilities_id' => 2,
                ]);
            }

            $index++;
        }
    }
}
