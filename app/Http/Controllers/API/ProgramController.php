<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController;
use App\Model\Program;
use Carbon\Carbon;

class ProgramController extends BaseController
{
    public function SaveProgram(Request $request)
    { 
        $datas = json_decode($request->getContent());
        try
        {
            if($datas != null)
            {
                foreach($datas as $data) {
                    $program = Program::where('slim_id',$data->program_id)->get();
                    
                    if($program->isEmpty()){ //insert new data
                        
                        $program = new Program;
                        
                        if($data->program_code != null){
                            $program->program_code = $data->program_code;
                            $program->program_description = $data->program_name;
                            $program->program_name = $data->program_name;
                            $program->isActive = $data->isActive ?? 'Y';
                            $program->slim_id = $data->program_id;
                            $program->created_at = Carbon::now();
                            $program->save();
                        }

                    }else{ //update eisting data
                        $program = Program::where('slim_id',$data->program_id)->first();
                        $program->program_code = $data->program_code;
                        $program->program_description = $data->program_name;
                        $program->program_name = $data->program_name;
                        $program->isActive = $data->isActive ?? 'Y';
                        $program->created_at = Carbon::now();
                        $program->save();
                    }               
                }

                return $this->sendResponse(count($datas).' data count.','Data saved successfully.');     
            }
            else
            {
                return $this->sendResponse(count($datas).' data count.','No Record Updated');     
            }
        }
        catch (\Exception $e){
            \Log::error($e);
            return $this->sendError('Data not saved.',$e->getMessage(),500);
        }
    }
}
