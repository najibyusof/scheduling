<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController;
use App\Model\Batch;
use Carbon\Carbon;

class BatchController extends BaseController
{
    public function SaveBatch(Request $request)
    { 
        $json = json_decode($request->getContent(), true);

        try
        {
            if($json != null)
            {
                foreach($json as $data) {


                    $batch = Batch::where('slim_id',$data['batch_id'])->first();
                    if($batch == "")
                    {
                        $batch = new Batch;
                    }

                    $batch->name = $data['batch_code'];
                    $batch->description = $data['batch_description'];
                    $batch->slim_id = $data['batch_id'];
                    $batch->save();             
                }
                return $this->sendResponse(count($json).' data.','Data saved successfully.');        

            }
            else
            {
                 return $this->sendResponse(count($datas).' data.','No Record Updated.');
            }
        }
        catch (\Exception $e){
            \Log::error($e);
            return $this->sendError('Data not saved.',$e->getMessage(),500);
        }
    }
}
