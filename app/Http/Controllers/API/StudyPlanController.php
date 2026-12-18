<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController;
use App\Model\Program;
use App\Model\StudyPlan;
use App\Model\Semester;
use App\Model\StudyPlanDetails;
use App\Model\Subject;
use Carbon\Carbon;

class StudyPlanController extends BaseController
{
    public function SaveStudyPlan(Request $request)
    { 
        $json = json_decode($request->getContent(), true);

        try
        {
            if($json != null)
            {
                foreach($json as $key=>$data) {
                    if($key == "studyplan")
                    {
                        foreach ($data as $studyplan) {

                            $studyPlan = StudyPlan::where('slim_id',$studyplan['id'])->first();
                            $program = Program::where('slim_id',$studyplan['program_id'])->first();
                            if($studyPlan == "")
                            {
                                $studyPlan = new StudyPlan;
                            }
                            $studyPlan->program_id = $program->id;
                            $studyPlan->study_plan_code = $studyplan['study_plan_code'];
                            $studyPlan->study_plan_name = $studyplan['study_plan_name'];
                            $studyPlan->study_plan_description = $studyplan['study_plan_description'];
                            $studyPlan->isActive = $studyplan['isActive'];
                            $studyPlan->slim_id = $studyplan['id'];
                            $studyPlan->save();
                        }
                    }
                    if($key == "semester")
                    {
                        foreach ($data as $semester) {

                            $Semester = Semester::where('slim_id',$semester['id'])->first();
                            if($Semester == "")
                            {
                                $Semester = new Semester;
                            }
                            $Semester->name = $semester['name'];
                            $Semester->description = $semester['description'];
                            $Semester->slim_id = $semester['id'];
                            $Semester->save();


                        }
                    }
                    if($key == "studyplandetails")
                    {
                        foreach ($data as $studyplandetails) {

                            $studyPlanDetails = StudyPlanDetails::where('slim_id',$studyplandetails['id'])->first();
                            $studyplan = StudyPlan::where('slim_id',$studyplandetails['study_plan_id'])->first();
                            $semester = Semester::where('slim_id',$studyplandetails['semester_id'])->first();
                            $subject = Subject::where('slim_id',$studyplandetails['course_id'])->first();
                            if($studyPlanDetails == "")
                            {
                                $studyPlanDetails = new StudyPlanDetails;
                            }
                            $studyPlanDetails->study_plan_id = $studyplan->id;
                            $studyPlanDetails->semester_id = $semester->id;
                            $studyPlanDetails->subject_id = $subject->id;
                            $studyPlanDetails->slim_id = $studyplandetails['id'];
                            $studyPlanDetails->save();
                        }
                    }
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
