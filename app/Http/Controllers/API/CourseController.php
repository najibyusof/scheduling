<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController;
use App\Model\Subject;
use App\Model\SubjectExamPaper;
use App\Model\SubjectStudentGroup;
use App\Model\Faculty;
use App\Model\ClassActivity;
use App\Model\TeachingLearning;
use App\Model\Group;
use App\Model\Educator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CourseController extends BaseController
{
    public function SaveCourse(Request $request)
    { 
        $json = json_decode($request->getContent(), true);

        try
        {
            if($json != null)
            {
                foreach($json as $key=>$data) {
                    if($key == "entity")
                    {
                        foreach ($data as $entity) {

                            $faculty = Faculty::where('slim_id',$entity['id'])->first();
                            if($faculty == "")
                            {
                                $faculty = new Faculty;
                            }
                            $faculty->faculty_code = $entity['entity_name'];
                            $faculty->faculty_name = $entity['entity_description'];
                            $faculty->slim_id = $entity['id'];
                            $faculty->save();

                        }
                    }
                    if($key == "classactivities")
                    {
                        foreach ($data as $classactivities) {

                            $classactivity = ClassActivity::where('slim_id',$classactivities['id'])->first();
                            if($classactivity == "")
                            {
                                $classactivity = new ClassActivity;
                            }
                            $classactivity->code = $classactivities['code'];
                            $classactivity->name = $classactivities['name'];
                            $classactivity->description = $classactivities['description'];
                            $classactivity->slim_id = $classactivities['id'];
                            $classactivity->save();
                        }
                    }
                    if($key == "teachinglearning")
                    {
                        $validator = Validator::make(['teachinglearning' => $data], [
                            'teachinglearning.*.slot_duration' => ['required', Rule::in(TeachingLearning::ALLOWED_DURATIONS)],
                        ], [
                            'teachinglearning.*.slot_duration.required' => 'Slot duration is required for every teaching and learning row.',
                            'teachinglearning.*.slot_duration.in' => 'Slot duration must be 30 to 600 minutes, in steps of 30.',
                        ]);
                        if ($validator->fails()) {
                            return $this->sendError('Data not saved.', $validator->errors()->all(), 422);
                        }

                        foreach ($data as $teachinglearning) {

                            $teaching_learning = TeachingLearning::where('slim_id',$teachinglearning['id'])->first();
                            $Activity = ClassActivity::where('slim_id',$teachinglearning['class_activity_id'])->first();
                            if($teaching_learning == "")
                            {
                                $teaching_learning = new TeachingLearning;
                            }
                            $teaching_learning->name = $teachinglearning['name'];                
                            $teaching_learning->description = $teachinglearning['description'];
                            $teaching_learning->class_activity_id = $Activity->id;
                            $teaching_learning->slot_duration = (int) $teachinglearning['slot_duration'];
                            $teaching_learning->slot_require = $teachinglearning['slot_require'];
                            $teaching_learning->slim_id = $teachinglearning['id'];
                            $teaching_learning->save();

                        }
                    }
                    if($key == "classgroup")
                    {
                        foreach ($data as $classgroup) {

                            $group = Group::where('slim_id',$classgroup['id'])->first();
                            if($group == "")
                            {
                                $group = new Group;
                            }
                            $group->group_name = $classgroup['class_name'];
                            $group->group_description = $classgroup['class_description'];
                            $group->slim_id = $classgroup['id'];
                            $group->save();
                        }
                    }
                    if($key == "course")
                    {
                        foreach ($data as $course) {

                            $subject = Subject::where('slim_id',$course['course_id'])->first();
                            if($subject == "")
                            {
                                $subject = new Subject;
                            }
                            $subject->subject_code = $course['course_code'];
                            $subject->subject_description = $course['course_description'];
                            $subject->subject_name = $course['course_description'];
                            $subject->credit_hour = $course['credit_hour'];
                            $subject->faculty_id = $course['entity_id'] ?? 1;
                            $subject->isActive = $course['isActive'] ?? 'Y';
                            $subject->facetoface = $course['facetoface'] ?? 0;
                            $subject->nonfacetoface = $course['nonfacetoface'] ?? 0;
                            $subject->over_recess_hour = $course['over_recess_hour'] ?? 0;
                            $subject->morning_slot_only = $course['morning_slot_only'] ?? 0;
                            $subject->afternoon_slot_only = $course['afternoon_slot_only'] ?? 0;
                            $subject->slim_id = $course['course_id'];
                            $subject->created_at = Carbon::now();
                            $subject->save();

                        }
                    }
                    if($key == "courseexampaper")
                    {
                        foreach ($data as $courseexampaper) {

                            $subjectexampaper = SubjectExamPaper::where('slim_id',$courseexampaper['id'])->first();
                            $subject = Subject::where('slim_id',$courseexampaper['course_id'])->first();
                            if($subjectexampaper == "")
                            {
                                $subjectexampaper = new SubjectExamPaper;
                            }
                            $subjectexampaper->subject_id = $subject->id;
                            $subjectexampaper->paper_code = $courseexampaper['paper_code'];
                            $subjectexampaper->paper_name = $courseexampaper['paper_name'];
                            $subjectexampaper->duration = $courseexampaper['duration'];
                            $subjectexampaper->created_at = Carbon::now();
                            $subjectexampaper->slim_id = $courseexampaper['id'];
                            $subjectexampaper->save();

                        }
                    }
                    if($key == "lecturer")
                    {
                        foreach ($data as $lecturer) {

                            $educator = Educator::where('slim_id',$lecturer['id'])->first();
                            if($educator == "")
                            {
                                $educator = new Educator;
                            }
                            $educator->educator_name = $lecturer['staff_name'];
                            $educator->educator_description = $lecturer['lecterur_description'];
                            $educator->slim_id = $lecturer['id'];
                            $educator->save();
    
                        }
                    }
                    if($key == "coursestudentgroup")
                    {
                        foreach ($data as $coursestudentgroup) {

                            $subjectstudentgroup = SubjectStudentGroup::where('slim_id',$coursestudentgroup['id'])->first();
                            $subject = Subject::where('slim_id',$coursestudentgroup['course_id'])->first();
                            $staff = Educator::where('slim_id',$coursestudentgroup['staff_id'])->first();
                            $group = Group::where('slim_id',$coursestudentgroup['group_id'])->first();
                            $teaching_learning = TeachingLearning::where('slim_id',$coursestudentgroup['teaching_learning_id'])->first();
                            if($subjectstudentgroup == "")
                            {
                                $subjectstudentgroup = new SubjectStudentGroup;
                            }
                            $subjectstudentgroup->subject_id = $subject->id;
                            $subjectstudentgroup->group_id = $group->id;
                            $subjectstudentgroup->group_capacity = $coursestudentgroup['group_capacity'];
                            $subjectstudentgroup->lecturer_id = $staff->id;
                            $subjectstudentgroup->teaching_learning_id = $teaching_learning->id;
                            $subjectstudentgroup->frequency = $coursestudentgroup['frequency'];
                            $subjectstudentgroup->isActive = $coursestudentgroup['isActive'];
                            $subjectstudentgroup->created_at = Carbon::now();
                            $subjectstudentgroup->slim_id = $subject['id'];
                            $subjectstudentgroup->save();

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
