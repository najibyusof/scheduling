<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Model\Campus;

class CampusTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $str= "15,B,Kampus Shah Alam,Kampus Shah Alam|15,B10,Kampus Dengkil,Kampus Dengkil|10,A,Kampus Seri Iskandar,Kampus Seri Iskandar|10,A2,Kampus Kota Ipoh,Kampus Kota Ipoh,Y|10,A3,Kampus Teluk Intan,Kampus Teluk Intan|10,A4,Kampus Tapah,Kampus Tapah|15,B3,Kampus INTEC,Kampus INTEC|15,B6,Kampus Sungai Buloh,Kampus Sungai Buloh|15,B7,Kampus Selayang,Kampus Selayang|15,B8,Kampus Puncak Alam,Kampus Puncak Alam|15,B9,Kampus Puncak Perdana,Kampus Puncak Perdana|8,C,Kampus Jengka,Kampus Jengka|8,C3,Kampus Kota, Raub,Kampus Kota, Raub|8,C4,Kampus Bukit Sekilau, Kuantan,Kampus Bukit Sekilau, Kuantan|3,D,Kampus Machang,Kampus Machang|3,D2,Kampus Kota, Kota Bharu,Kampus Kota, Kota Bharu|1,J,Kampus Segamat,Kampus Segamat|1,J2,Kampus Larkin, JB,Kampus Larkin, JB|1,J4,Kampus Pasir Gudang,Kampus Pasir Gudang|2,K,Kampus Merbok,Kampus Merbok|6,M,Kampus Alor Gajah,Kampus Alor Gajah|6,M1,Kampus Kota, Bandaraya Melaka,Kampus Kota, Bandaraya Melaka|6,M3,Kampus Jasin,Kampus Jasin|7,N,Kampus Melang,Kampus Melang|7,N3,Kampus Beting,Kampus Beting|7,N4,Kampus Seremban 3,Kampus Seremban 3|9,P,Kampus Permatang Pauh,Kampus Permatang Pauh|9,P2,Kampus Bertam,Kampus Bertam|9,P3,Kampus Balik Pulau,Kampus Balik Pulau|14,Q,Kampus Kota Samarahan,Kampus Kota Samarahan|14,Q3,Kampus Mukah,Kampus Mukah|14,Q5,Kampus Sg Pinang, Kota Samarahan,Kampus Sg Pinang, Kota Samarahan|11,R,Kampus Arau,Kampus Arau|13,S,Kampus Kota Kinabalu,Kampus Kota Kinabalu|13,S2,Kampus Kota, Tawau,Kampus Kota, Tawau|16,T,Kampus Dungun,Kampus Dungun|16,T4,Kampus Bukit Besi, Terengganu,Kampus Bukit Besi, Terengganu|16,T5,Kampus Cendering, K.Terengganu,Kampus Cendering, K.Terengganu";

        $arr = explode("|",$str);
        for ($a=0;$a<count($arr);$a++){
            $arr1 = explode(",",$arr[$a]);
            $obj = Campus::updateOrCreate(
                [
                    'code'=>$arr1[1],
                ],
                [
                    'state_id'=>$arr1[0],
                    'name'=>$arr1[2],
                    'description'=>$arr1[3]
                ]
            );
        }
    }
}
