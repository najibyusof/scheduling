<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController;
use App\Model\Building;
use App\Model\Campus;
use App\Model\Level;
use App\Model\Room;
use App\Model\RoomSuitability;
use App\Model\Suitability;
use App\Model\Zone;

class RoomController extends BaseController
{
    public function store(Request $request)
    {
        $datas = json_decode($request->getContent(), true);

        try
        {
            if($datas != null) {

                foreach($datas as $data) {

                    if(Campus::where('sms_id',$data['campus']['id'])->first() != null) {
                        $campus = Campus::where('sms_id',$data['campus']['id'])->first();
                    } else {
                        $campus = new Campus;
                    }
                    $campus->code = $data['campus']['campus_code'];
                    $campus->name = $data['campus']['campus_name'];
                    $campus->description = $data['campus']['campus_description'];
                    $campus->isActive = $data['campus']['isActive'];
                    $campus->sms_id = $data['campus']['id'];
                    $campus->save();

                    if(Zone::where('sms_id',$data['zone']['id'])->first() != null) {
                        $zone = Zone::where('sms_id',$data['zone']['id'])->first();
                    } else {
                        $zone = new Zone;
                    }
                    $zone->code = $data['zone']['zone_code'];
                    $zone->name = $data['zone']['zone_name'];
                    $zone->description = $data['zone']['zone_description'];
                    $zone->campus_id = $campus->id;
                    $zone->isActive = $data['zone']['isActive'];
                    $zone->sms_id = $data['zone']['id'];
                    $zone->save();

                    if(Building::where('sms_id',$data['building']['id'])->first() != null) {
                        $building = Building::where('sms_id',$data['building']['id'])->first();
                    } else {
                        $building = new Building;
                    }
                    $building->code = $data['building']['building_code'];
                    $building->name = $data['building']['building_name'];
                    $building->description = $data['building']['building_description'];
                    $building->zone_id = $zone->id;
                    $building->isActive = $data['building']['isActive'];
                    $building->sms_id = $data['building']['id'];
                    $building->save();

                    if(Level::where('sms_id',$data['level']['id'])->first() != null) {
                        $level = Level::where('sms_id',$data['level']['id'])->first();
                    } else {
                        $level = new Level;
                    }
                    $level->code = $data['level']['level_code'];
                    $level->name = $data['level']['level_name'];
                    $level->description = $data['level']['level_description'];
                    $level->building_id = $building->id;
                    $level->isActive = $data['level']['isActive'];
                    $level->sms_id = $data['level']['id'];
                    $level->save();

                    if(Room::where('sms_id',$data['id'])->first() != null) {
                        $room = Room::where('sms_id',$data['id'])->first();
                    } else {
                        $room = new Room;
                    }
                    $room->building_id = $building->id;
                    $room->level_id = $level->id;
                    $room->code = $data['room_code'];
                    $room->name = $data['room_name'];
                    $room->description = $data['room_description'];
                    $room->isActive = $data['isActive'];
                    $room->sms_id = $data['id'];
                    $room->save();

                    foreach($data['suitabilities'] as $suitability) {

                        if(Suitability::where('sms_id',$suitability['room_suitability']['id'])->first() != null) {
                            $tblSuitability = Suitability::where('sms_id',$suitability['room_suitability']['id'])->first();
                        } else {
                            $tblSuitability = new Suitability;
                        }
                        $tblSuitability->name = $suitability['room_suitability']['room_suitability'];
                        $tblSuitability->description = $suitability['room_suitability']['room_suitability_description'];
                        $tblSuitability->isActive = $suitability['room_suitability']['isActive'];
                        $tblSuitability->sms_id = $suitability['room_suitability']['id'];
                        $tblSuitability->save();

                        if(RoomSuitability::where('room_id',$room->id)->where('suitability_id',$tblSuitability->id)->first() != null) {
                            $room_suitabilities = RoomSuitability::where('room_id',$room->id)->where('suitability_id',$tblSuitability->id)->first();
                        } else {
                            $room_suitabilities = new RoomSuitability;
                        }
                        $room_suitabilities->room_id = $room->id;
                        $room_suitabilities->suitability_id = $tblSuitability->id;
                        $room_suitabilities->capacity = $suitability['capacity'];
                        $room_suitabilities->save();
                    }

                }

                return $this->sendResponse(count($datas).' data.','Data saved successfully.');

            }
            else
            {
                return $this->sendResponse(count($datas).' data.','No Record Updated');
            }
        } catch (\Exception $e){
            \Log::error($e);

            return $this->sendError('Data not saved.',$e->getMessage(),500);
		}
    }
}
