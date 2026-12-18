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
        $str = "ASASI,Pusat Asasi UiTM Dengkil,Pusat Asasi UiTM Dengkil";

        $arr = explode("|",$str);
        for ($a=0;$a<count($arr);$a++){
            $arr1 = explode(",",$arr[$a]);
            $obj = Zone::create(
                [
                    'code'=>$arr1[0],
                    'name'=>$arr1[1],
                    'description'=>$arr1[2]
                ]
            );
        }

        $str = "1,2";

        $arr = explode("|",$str);
        for ($a=0;$a<count($arr);$a++){
            $arr1 = explode(",",$arr[$a]);
            $obj = ZoneCampus::create(
                [
                    'zone_id'=>$arr1[0],
                    'campus_id'=>$arr1[1],
                ]
            );
        }

    }
}
