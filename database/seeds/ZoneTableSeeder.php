<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Model\Zone;
use App\Model\ZoneCampus;

class ZoneTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $str = "ASASI,Pusat Asasi Dengkil,Pusat Asasi Dengkil";

        $arr = explode("|",$str);
        for ($a=0;$a<count($arr);$a++){
            $arr1 = explode(",",$arr[$a]);
            $obj = Zone::updateOrCreate(
                [
                    'code'=>$arr1[0],
                ],
                [
                    'name'=>$arr1[1],
                    'description'=>$arr1[2]
                ]
            );

            ZoneCampus::firstOrCreate(
                [
                    'zone_id'=>$obj->id,
                    'campus_id'=>2,
                ]
            );
        }

    }
}
