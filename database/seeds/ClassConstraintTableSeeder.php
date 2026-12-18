<?php

use Illuminate\Database\Seeder;
use App\Model\ClassesConstraints;
use App\Model\Class_;
use Carbon\Carbon;

class ClassConstraintTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ClassesConstraints::truncate();

        foreach (Class_::get() as $class){
            for ($a=0;$a<$class->frequency;$a++){
                $cc = ClassesConstraints::create([
                    'class_id' => $class->id,
                    'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                    'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
                ]);
            }
        }
    }
}
