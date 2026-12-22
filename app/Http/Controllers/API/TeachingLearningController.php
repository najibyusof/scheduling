<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController;
use App\Model\TeachingLearning;
use Carbon\Carbon;
use App\Models;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class TeachingLearningController extends BaseController
{
    public function SaveTeaching(Request $request)
    {
        $json = json_decode($request->getContent(), true);

        try
        {
            if($json != null)
            {
                $validator = Validator::make(['teachings' => $json], [
                    'teachings.*.slot_duration' => ['required', Rule::in(TeachingLearning::ALLOWED_DURATIONS)],
                ], [
                    'teachings.*.slot_duration.required' => 'Slot duration is required for every teaching and learning row.',
                    'teachings.*.slot_duration.in' => 'Slot duration must be 30 to 600 minutes, in steps of 30.',
                ]);
                if ($validator->fails()) {
                    return $this->sendError('Data not saved.', $validator->errors()->all(), 422);
                }

                foreach($json as $data) {


                    $teachinglearning = TeachingLearning::where('slim_id',$data['id'])->first();
                    if($teachinglearning == "")
                    {
                        $teachinglearning = new TeachingLearning;
                    }

                    $teachinglearning->name = $data['name'];
                    $teachinglearning->description = $data['description'];
                    $teachinglearning->class_activity_id = $data['class_activity_id'];
                    $teachinglearning->slot_duration = (int) $data['slot_duration'];
                    $teachinglearning->slot_require = $data['slot_require'];
                    $teachinglearning->slim_id = $data['id'];
                    $teachinglearning->save();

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
