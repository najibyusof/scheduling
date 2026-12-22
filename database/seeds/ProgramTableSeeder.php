<?php

use Illuminate\Database\Seeder;
use App\Model\Program;
use Carbon\Carbon;

class ProgramTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $str = "PI009,FOUNDATION IN ENGINEERING,ASASI KEJURUTERAAN|PI007,M.O.H.E LAW FOUNDATION,ASASI UNDANG-UNDANG K.P.T.M|PI005,LAW FOUNDATION,ASASI UNDANG-UNDANG|PI020,FOUNDATION IN TESL,ASASI TESL|PI080,FOUNDATION IN SCIENCE,ASASI SAINS";

        $arr = explode("|",$str);
        for ($a=0;$a<count($arr);$a++){
            $arr1 = explode(",",$arr[$a]);
            $obj = Program::updateOrCreate(
                [
                    'program_code'=>$arr1[0],
                ],
                [
                    'faculty_id'=>1,
                    'program_name'=>$arr1[1],
                    'program_description'=>$arr1[2]
                ]
            );

        }
    }
}
