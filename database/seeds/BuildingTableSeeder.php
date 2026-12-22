<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Model\Building;

class BuildingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	$str = "DINAMIK,Blok Dinamik,Blok Dinamik di Kampus Dengkil,1|ETIKA,Blok Etika,Blok Etika di Kampus Dengkil,1|PROGRESSIF,Blok Progressif,Blok Progressif di Kampus Dengkil,1|ANJUNG,Blok Anjung Dengkil,Blok Anjung Dengkil di Kampus Dengkil,1|STUDIO ,Studio,Blok Studio di Kampus Dengkil,1";

    	$arr = explode("|",$str);
        for ($a=0;$a<count($arr);$a++){
            $arr1 = explode(",",$arr[$a]);
            $obj = Building::updateOrCreate(
                [
                    'code'=>$arr1[0],
                ],
                [
                    'name'=>$arr1[1],
                    'description'=>$arr1[2],
                    'zone_id'=>$arr1[3],
                    'campus_id'=>2
                ]
            );
        }
    }
}
