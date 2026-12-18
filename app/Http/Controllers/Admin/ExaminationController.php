<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Model\Examination;
use App\Model\ExaminationDetails;
use App\Model\Program;
use App\Model\Subject;
use App\Model\ExamTimeSlot;
use App\Model\ExamTimeSlotDetail;
use App\Model\SubjectExamPaper;
use App\Model\ExaminationCourse;
use App\Model\Campus;
use App\Model\Zone;
use App\Model\Building;
use App\Model\Level;
use App\Model\Room;
use App\Model\RoomSuitability;
use App\Model\SubjectStudentGroup;
use App\Model\AcademicSession;
use Auth;
use Carbon\Carbon;
use PDF;

class ExaminationController extends Controller
{
    public function index()
    {
        $timetables = Examination::all();                
        return view('examinationschedule.viewexaminationschedule', compact('timetables'));
    }

    public function create(){
        $programs = Program::where('isActive','=','Y')->get();
    	$campus = Campus::where('isActive','=','Y')->get();
    	$subjects = Subject::where('isActive','=','Y')
                    ->wherein('id', function($query){
                       $query->select('subject_id')
                       ->from('subject_exam_papers')
                       ->where('isActive','=','Y');
                    })->get();
        $timeslots = ExamTimeSlot::where('isActive','=','Y')->get();
        $academicsessions = AcademicSession::all();
        return view('examinationschedule.createexaminationschedule', compact('campus','subjects','timeslots','programs','academicsessions'));
    }

    public function store(Request $request){
        $validationRule = [
            'name' => 'required',
            'description' => 'required',
            'program' => 'required',
            'academic' => 'required',
            'timeslot' => 'required',
            'campus' => 'required',
            'lstSubject' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
            'program' => 'Field program is required',
            'academic' => 'Field academic calendar is required',
            'timeslot.required' => 'Field time slot is required',
            'campus.required' => 'Field campus is required',
            'lstSubject.required' => 'At least one subject is required',
            'start_date.required' => 'Field start date is required',
            'end_date.required' => 'Field end date is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $exam = new Examination;
        $exam->examinations_id = generateId('ET','examinations','examinations_id');
        $exam->name = $request->name;
        $exam->description = $request->description;
        $exam->program_id = $request->program;
        $exam->academic_calendar_activity_id = $request->academic;
        $exam->campus_id = $request->campus;
        $exam->start_date = Carbon::createFromFormat('d/m/Y', $request->start_date);
        $exam->end_date = Carbon::createFromFormat('d/m/Y', $request->end_date);
        $exam->exam_time_slot_id = $request->timeslot;
        $exam->created_by = Auth::user()->users_id;
        $exam->save();

        $subjects = $request->lstSubject;

        foreach($subjects as $subject){
            $papers = SubjectExamPaper::where('subject_id','=',$subject)->get();

            foreach ($papers as $paper){
                $ec = new ExaminationCourse;
                $ec->examination_course_id = generateId('EC','examination_courses','examination_course_id');
                $ec->examinations_id = $exam->examinations_id;
                $ec->subject_id = $paper->subject_id;
                $ec->subject_exam_papers_id = $paper->id;
                $ec->save();
            }
        }

        session(['successStatus' => 'Successfully add examination timetable. Please continue with examination timetable constraint details.']);
        return response()->json(array('success' => true, 'examID' => encrypt($exam->examinations_id)));
    }

    public function edit($id){
        $programs = Program::where('isActive','=','Y')->get();
        $campus = Campus::where('isActive','=','Y')->get();
        $subjects = Subject::where('isActive','=','Y')
                    ->wherein('id', function($query){
                       $query->select('subject_id')
                       ->from('subject_exam_papers')
                       ->where('isActive','=','Y');
                    })->get();
        $timeslots = ExamTimeSlot::where('isActive','=','Y')->get();
        $exam = Examination::find(decrypt($id));
        $examcourses = $this->retrieveData(decrypt($id));
        $slots = ExamTimeSlotDetail::where('exam_time_slots_id','=',$exam->exam_time_slot_id)->select('start_time')->distinct()->get();
        return view('examinationschedule.editexaminationschedule', compact('exam','examcourses','campus','subjects','timeslots','slots','programs'));
    }

    public function update(Request $request, $id){
        $validationRule = [
            'name' => 'required',
            'description' => 'required',
            'program' => 'required',
            'academic' => 'required',
            'timeslot' => 'required',
            'campus' => 'required',
            'lstSubject' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
            'program' => 'Field program is required',
            'academic' => 'Field academic calendar is required',
            'timeslot.required' => 'Field time slot is required',
            'campus.required' => 'Field campus is required',
            'lstSubject.required' => 'At least one subject is required',
            'start_date.required' => 'Field start date is required',
            'end_date.required' => 'Field end date is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $exam = Examination::find(decrypt($id));
        $exam->name = $request->name;
        $exam->description = $request->description;
        $exam->program_id = $request->program;
        $exam->academic_calendar_activity_id = $request->academic;
        $exam->campus_id = $request->campus;
        $exam->start_date = Carbon::createFromFormat('d/m/Y', $request->start_date);
        $exam->end_date = Carbon::createFromFormat('d/m/Y', $request->end_date);
        $exam->exam_time_slot_id = $request->timeslot;
        $exam->save();
        
        session(['successStatus' => 'Successfully update examination timetable.']);
        return response()->json(array('success' => true));
    }

    public function destroy(Request $request)
    {
        //$details = TimetableDetail::where('timetables_id','=',decrypt($request->id));
        //$details->delete();

        //$temps = ExaminationCourse::where('examinations_id','=',decrypt($request->id))->get();

        //foreach ($temps as $temp){
        //   $audit = TimetableAudit::where('timetable_courses_id','=',$temp->id);
        //    $audit->delete();

        //    $tsg = TimetableConstraintSubjectGroup::where('timetable_courses_id','=',$temp->id);
        //    $tsg->delete();
        //}

        $exc = ExaminationCourse::where('examinations_id','=',decrypt($request->id));
        $exc->delete();

        $examination =  Examination::find(decrypt($request->id));
        $examination->delete();

        session(['successStatus' => 'Successfully remove exam timetable']);
        return response()->json(array('success' => true));
    }

    public function removePaper(Request $request){
        $ec = ExaminationCourse::find($request->id);
        $examID = $ec->examinations_id;
        $examcourses = ExaminationCourse::find($request->id);        
        $examcourses->delete();

        $data = $this->retrieveData($examID);
        return response()->json($data);
    }

    public function storePaper(Request $request){
        if ($request->status==1){
            $papers = SubjectExamPaper::where('subject_id','=',$request->subject)->get();

            foreach ($papers as $paper){
                $ec = new ExaminationCourse;
                $ec->examination_course_id = generateId('EC','examination_courses','examination_course_id');
                $ec->examinations_id = $request->examinations;
                $ec->subject_id = $paper->subject_id;
                $ec->subject_exam_papers_id = $paper->id;
                $ec->save();
            }
        } else {
            $ttc = ExaminationCourse::where('subject_id','=',$request->subject)->where('examinations_id','=',$request->examinations);
            $ttc->delete();
        }
        
        $data = $this->retrieveData($request->examinations);
        return response()->json($data);
    }

    public function retrieveData($id){
        $data = DB::table('examination_courses')
                ->join('subject','examination_courses.subject_id','=','subject.id')
                ->join('subject_exam_papers','examination_courses.subject_exam_papers_id','=','subject_exam_papers.id')
                ->select('examination_courses.examination_course_id','examination_courses.subject_id','subject.subject_code','subject.subject_name','subject_exam_papers.paper_code','subject_exam_papers.paper_name','subject_exam_papers.duration','examination_courses.priority','examination_courses.prefer_start_time','examination_courses.prefer_date','examination_courses.prefer_room','examination_courses.invigilator','examination_courses.status','examination_courses.reason')
                ->where('examination_courses.examinations_id','=',$id)
                ->orderBy('subject.subject_code','Desc')
                ->get();
        return $data;
    }

    public function generate(Request $request){
        set_time_limit(0);
        $exam = Examination::find(decrypt($request->id));
        $startDate = $exam->start_date;
        $endDate = $exam->end_date;
        $slotDate = '';
        $day_id = '';
        $slotID = '';
        $room = 1;
        $subject = '';
        $examPaper = '';
        $found = false;
        $status = 0;
        $reason = '';

        $periods = getDatesFromRange($startDate,$endDate);
        shuffle($periods);
        
        for ($p=1;$p<21;$p++) {
            if($p==20) {$p=999;}
            $slots = ExaminationCourse::where('examinations_id','=',$exam->examinations_id)->where('priority','=',$p)->inRandomOrder()->get();

            foreach ($slots as $slot){
                $subject = $slot->subject_id;
                $examPaper = $slot->subject_exam_papers_id;

                if ($slot->prefer_date==null){
                    foreach ($periods as $period){
                        $slotDate = $period;
                        $timestamp = strtotime($period);
                        $day_id = date('w', $timestamp);

                        if ($day_id==0) {$day_id=7;}

                        if ($slot->prefer_time!=null){
                            $ets = ExamTimeSlotDetail::where('exam_time_slots_id','=',$exam->exam_time_slot_id)->where('day_id','=',$day_id)->where('start_time','=',$slot->prefer_time)->get();
                            $slotID = $ets->id;
                        } else {
                            $etss = ExamTimeSlotDetail::where('exam_time_slots_id','=',$exam->exam_time_slot_id)->where('day_id','=',$day_id)->inRandomOrder()->get();

                            foreach ($etss as $ets){
                                $slotID = $ets->id;
                            }
                        }
                        
                        if(slotEmpty($slotDate,$day_id,$slotID)==false){
                            $found=false;
                            break;
                        } else {
                            if (checkStudentExamClash($slotDate,$day_id,$slotID,$subject)){
                                $found=false;
                                break;
                            } 
                        }
                    }    
                } else {
                    $slotDate = $slot->prefer_date;

                    $timestamp = strtotime($slotDate);
                    $day_id = date('w', $timestamp);

                    if ($day_id==0) {$day_id=7;}

                    if ($slot->prefer_time!=null){
                        $ets = ExamTimeSlotDetail::where('exam_time_slots_id','=',$exam->exam_time_slot_id)->where('day_id','=',$day_id)->where('start_time','=',$slot->prefer_time)->get();
                        $slotID = $ets->id;
                    } else {
                        
                    }

                    if(slotEmpty($slotDate,$day_id,$slotID)==false){
                        $found=false;
                        break;
                    } else {
                        if (checkStudentExamClash($slotDate,$day_id,$slotID,$subject)){
                            $found=false;
                            break;
                        } 
                    }                   
                }
                
                if ($found==false){
                    $et = new ExaminationDetails;
                    $et->examinations_id = $exam->examinations_id;
                    $et->examination_course_id = $slot->examination_course_id;
                    $et->slot_date = $slotDate;
                    $et->day_id = $day_id;
                    $et->slot_id = $slotID;
                    $et->room_id = $room;
                    $et->subject_id = $subject;
                    $et->subject_exam_papers_id = $examPaper;
                    $et->created_by = Auth::user()->users_id;
                    $et->updated_by = Auth::user()->users_id;
                    $et->save();

                    $status = 1;
                } else {
                    $status = 0;
                } 

                $up = ExaminationCourse::find($slot->examination_course_id);
                $up->status = $status;
                $up->save();               
            }
        }

        session(['successStatus' => 'Successfully generate timetable']);
        return response()->json(array('success' => true));
    }

    public function dropSchedular(Request $request){
        $up = ExaminationCourse::where('examinations_id','=',decrypt($request->id))->update(['status'=>0, 'reason'=>null]);

        $et = ExaminationDetails::where('examinations_id','=',decrypt($request->id));
        $et->delete();

        session(['successStatus' => 'Successfully drop schedular']);
        return response()->json(array('success' => true));
    }

    public function duplicate(Request $request){
        session(['successStatus' => 'Successfully duplicate timetable']);
        return response()->json(array('success' => true));
    }

    public function changeSlot(Request $request){
        $examcourses = ExaminationCourse::find($request->id);
        $examID = $examcourses->examinations_id;
        $examcourses->prefer_start_time = $request->start_time;        
        $examcourses->save();

        $data = $this->retrieveData($examID);
        return response()->json($data);
    }

    public function changePriority(Request $request){
        $examcourses = ExaminationCourse::find($request->id);
        $examID = $examcourses->examinations_id;
        $examcourses->priority = $request->priority;        
        $examcourses->save();

        $data = $this->retrieveData($examID);
        return response()->json($data);
    }

    public function changeDate(Request $request){
        $examcourses = ExaminationCourse::find($request->id);
        $examID = $examcourses->examinations_id;
        $examcourses->prefer_date = Carbon::createFromFormat('d/m/Y', $request->preferDate);        
        $examcourses->save();

        $data = $this->retrieveData($examID);
        return response()->json($data);
    }

    public function viewfullcalendar($id){
        $details = ExaminationDetails::where('examinations_id','=',decrypt($id))->orderBy('subject_exam_papers_id','ASC')->orderBy('slot_id','ASC')->orderBy('day_id','ASC')->orderBy('slot_date','ASC')->orderBy('subject_id','ASC')->get();        

        $subject = '';
        $paper = '';
        $group = '';
        $start_time = '';
        $end_time = '';
        $room = '';
        $lecturer = '';
        $duration = '';
        $crdate = '';
        $datas=[];

        $i = 1;
        foreach ($details as $detail){
            //$lstart = $start;
            $store = 0;
            if ($subject==''){
                $subject = strtoupper($detail->subject->subject_code).' '.strtoupper($detail->subject->subject_name);
                //$group = $detail->group->group_name;
                $start_time = $detail->slot->start_time;
                $paper = $detail->paper->paper_code.'-'.$detail->paper->paper_name;
                //$end_time = $detail->slot->end_time;
                
                
                //$lecturer = $detail->lecturer->educator_name;
                $duration = $detail->paper->duration.'  minutes';
                $crdate = $detail->slot_date->format('Y-m-d');
                if ($detail->course->invigilator!=null){
                    $lecturer = $detail->course->invigilator;
                } else {
                    $lecturer = '';
                }
                                     
            } else {
                if ($subject != strtoupper($detail->subject->subject_code).' '.strtoupper($detail->subject->subject_name) || $paper != $detail->paper->paper_code.'-'.$detail->paper->paper_name || $crdate != $detail->slot_date){
                    $store=1;
                } else {
                    //$end_time = $detail->slot->end_time;
                }
            }
            
            if ($store==1){
                $datas[]=[
                    'id' => $i,
                    'title' => $paper,
                    'start' => $crdate.' '.$start_time,
                    'end' => $crdate.' '.$end_time,                    
                    'description' => '<div>'.$subject.'<br/>'.$duration.'<br/>'.$lecturer.'<br/>'.$room.'</div>'
                ];
                
                $subject = strtoupper($detail->subject->subject_code).' '.strtoupper($detail->subject->subject_name);
                //$group = $detail->group->group_name;
                $start_time = $detail->slot->start_time;
                $paper = $detail->paper->paper_code.'-'.$detail->paper->paper_name;
                //$end_time = $detail->slot->end_time;
                
                //$lecturer = $detail->lecturer->educator_name;
                $duration = $detail->paper->duration.'  minutes';
                $crdate = $detail->slot_date->format('Y-m-d');
                if ($detail->course->invigilator!=null){
                    $lecturer = $detail->course->invigilator;
                } else {
                    $lecturer = '';
                }
                $i += 1;
            }            
        }
        
        $datas[]=[
            'id' => $i,
            'title' => $paper,
            'start' => $crdate.' '.$start_time,
            'end' => $crdate.' '.$end_time,                    
            'description' => '<div>'.$subject.'<br/>'.$duration.'<br/>'.$lecturer.'<br/>'.$room.'</div>'
        ];
        
        return view ('examinationschedule.viewexamfullcalendar',compact('datas'));
    }

    public function addInvigilatorModal($id){
        $etc = ExaminationCourse::find($id);
        $lecs = SubjectStudentGroup::where('subject_id','!=',$etc->subject_id)->select('lecturer_id')->distinct()->get();
        return view('examinationschedule.addinvigilatormodal',compact('etc','lecs'));   
    }

    public function updateInvigilator(Request $request){
        $lec = ExaminationCourse::find(decrypt($request->id));
        $examID = $lec->examinations_id;
        $lec->invigilator = $request->invigilator!=''? $request->invigilator:null;
        $lec->save();

        $data = $this->retrieveData($examID);
        return response()->json($data);
    }

    public function updateVenue(Request $request){
        $room = ExaminationCourse::find(decrypt($request->id));
        $examID = $room->examinations_id;
        $room->prefer_room = $request->roomlist!=''? $request->roomlist:null;
        $room->save();

        $data = $this->retrieveData($examID);
        return response()->json($data);
    }

    public function addSpaceModal($id){
        $etc = ExaminationCourse::find($id);
        $examination = Examination::find($etc->examinations_id);
        $suitability = 4;
        $capacity = 20;
        $tree = $this->getSpaceInfo($etc->prefer_room,$suitability,$capacity,$examination->campus_id);

        return view('examinationschedule.addspacemodal',compact('tree','etc'));
    }

    public function getSpaceInfo($selected,$suitability,$capacity,$campusID){
        $campuses = Campus::where('id','=',$campusID)->get();
        $zones = Zone::all();
        $buildings = Building::all();
        $levels = Level::all();
        $rooms = Room::join('room_suitabilities','room.id','room_id')->where('room_suitabilities.capacity','>=',$capacity)->where('room_suitabilities.suitability_id','=',$suitability)->where('isActive','=','Y')->get();
        $tree = '<ul id="tree1">';
        $arr = explode(',',$selected);

        foreach ($campuses as $campus){
            $tree .= '<li><a href="#">'.$campus->code.'-'.$campus->name.'</a>';
            if (count($campus->zone)){
                $tree .= '<ul>';
                foreach ($zones as $zone) {
                    if ($zone->campus_id==$campus->id){
                        $tree .= '<li><a href="#">'.$zone->code.'-'.$zone->name.'</a>';
                        if (count($zone->building)){
                            $tree .= '<ul>';
                            foreach ($buildings as $building) {
                                if ($building->zone_id==$zone->id){
                                    $tree .= '<li><a href="#">'.$building->code.'-'.$building->name.'</a>';
                                    if (count($building->level)){
                                        $tree .= '<ul>';
                                        foreach ($levels as $level) {
                                            if ($level->building_id==$building->id){
                                                $tree .= '<li><a href="#">'.$level->code.'-'.$level->name.'</a>';
                                                if (count($level->room)){
                                                    $tree .= '<ul>';
                                                    foreach ($rooms as $room) {
                                                        if ($room->level_id==$level->id){
                                                            $chk = '';
                                                            for ($a=0;$a<sizeof($arr);$a++){
                                                                if($room->id==$arr[$a]){
                                                                    $chk = 'checked';
                                                                }
                                                            }
                                                            $tree .= '<li><input name="lstRoom" type="checkbox" style="margin-right: 10px; cursor: pointer;" value="'.$room->room_id.'" '.$chk.' />'.$room->code.'-'.$room->name.'</li>';
                                                        }
                                                    }
                                                    $tree .= '</ul>';
                                                }
                                                $tree .= '</li>';
                                            }
                                        }
                                        $tree .= '</ul>';
                                    }
                                    $tree .= '</li>';
                                }
                            }
                            $tree .= '</ul>';
                        }
                        $tree .= '</li>';
                    }
                }
                $tree .= '</ul>';
            }
            $tree .= '</li>';
        }
        $tree .= '</ul>';

        return $tree;
    }

    public function exportexamtimetable($id){
        $exam = Examination::find(decrypt($id));
        $etc = ExaminationCourse::where('examinations_id','=',decrypt($id))->get();
        $ecds = ExaminationDetails::where('examinations_id','=',decrypt($id))->orderBy('slot_date','Asc')->get();
        $rooms = Room::all();
        $pdf = PDF::loadView('examinationschedule.exportexamtimetable',compact('ecds','rooms'));
        $pdf->setPaper('A3', 'landscape');
        $pdf->setWarnings(false);
        return $pdf->download('ExamTimetable.pdf');
    }
}
