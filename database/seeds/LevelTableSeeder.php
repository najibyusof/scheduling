<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Model\Level;

class LevelTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	$str = "DINAMIK_A1,Aras 1,Aras 1 Blok Dinamik Kampus Dengkil,1|DINAMIK_A2,Aras 2,Aras 2 Blok Dinamik Kampus Dengkil,1|DINAMIK_A3,Aras 3,Aras 3 Blok Dinamik Kampus Dengkil,1|DINAMIK_A4,Aras 4,Aras 4 Blok Dinamik Kampus Dengkil,1|DINAMIK_A5,Aras 5,Aras 5 Blok Dinamik Kampus Dengkil,1|DINAMIK_A6,Aras 6,Aras 6 Blok Dinamik Kampus Dengkil,1|ETIKA_A1,Aras 1 ,Aras 1 Blok Etika Kampus Dengkil,2|ETIKA_A2,Aras 2,Aras 2 Blok Etika Kampus Dengkil,2|ETIKA_A3,Aras 3,Aras 3 Blok Etika Kampus Dengkil,2|ETIKA_A4,Aras 4,Aras 4 Blok Etika Kampus Dengkil,2|ETIKA_A5,Aras 5,Aras 5 Blok Etika Kampus Dengkil,2|PROGRESSIF_A1,Aras 1 ,Aras 1 Blok Progressif Kampus Dengkil,3|PROGRESSIF_A2,Aras 2 ,Aras 2 Blok Progressif Kampus Dengkil,3|PROGRESSIF_A3,Aras 3 ,Aras 3 Blok Progressif Kampus Dengkil,3|PROGRESSIF_A4,Aras 4,Aras 4 Blok Progressif Kampus Dengkil,3|STUDIO_L1,Aras 1,Aras 1 Studio Kampus Dengkil,5";

    	$arr = explode("|",$str);
        for ($a=0;$a<count($arr);$a++){
            $arr1 = explode(",",$arr[$a]);
            $obj = Level::updateOrCreate(
                [
                    'code'=>$arr1[0],
                ],
                [
                    'name'=>$arr1[1],
                    'description'=>$arr1[2],
                    'building_id'=>$arr1[3]
                ]
            );
        }
    }
}
