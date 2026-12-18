<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\AcademicSession;
use App\User;
use App\Model\UserRole;
use App\Model\Group;
use App\Model\Zone;
use App\Model\Program;
use App\Model\Subject;
use App\Model\Campus;
use App\Model\Room;
use App\Model\TimetableDetail;
use App\Model\TimeSlot;
use App\Model\LecturerConfig;
use App\Model\ClassStudentGroup;
use App\Model\Slot;
use App\Model\CalendarDay;
use App\Model\Class_;
use App\Model\Timetable;
use App\Model\LecturerWeek;
use App\Model\ClassActivity;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PDF;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $timetables = TimetableDetail::find(0);
        $academicsessions = AcademicSession::select('id','academic_session_name')->get();
        $ur = UserRole::where('role_id',5)->pluck('users_id');
        $lecturers = User::select('users_id','name','username')->whereIn('users_id',$ur)->orderby('name','ASC')->get();
        $groups = Group::select('group_name')->orderby('group_name','ASC')->groupBy('group_name')->get();
        $faculties = Zone::select('id','code','name')->orderby('code','ASC')->get();
        $programs = Program::select('id','program_code','program_name')->orderby('program_code','ASC')->get();
        $subjects = Subject::select('id','subject_code','subject_name')->orderby('subject_code','ASC')->get();
        $campuses = Campus::select('id','code','name')->orderby('code','ASC')->get();
        $rooms = Room::select('id','code','name')->orderby('code','ASC')->get();
        return view('report.viewReport', compact('academicsessions','lecturers','groups','faculties','programs','subjects','campuses','rooms'));
    }

    public function listtimetable(Request $request){
        $session = "-";
        if ($request->academicsession){
            $session = $request->academicsession;
        }

        $ttd = TimetableDetail::when($session,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('academicsession_id',$request->academicsession);
            });
        })->select('slot_date')->where('day_id',1)->orderby('slot_date','ASC')->first();
        if($ttd) {
            $dates = TimetableDetail::where('slot_date','>=',$ttd->slot_date)->orderby('slot_date','ASC')->distinct()->limit(15)->get(['slot_date']);
        }

        $db = TimetableDetail::with('slot','subject','classactivity','room','group.studentgroup.groups','lecturer')->when($request->campus,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('campus_id',$request->campus);
            });
        })->when($request->faculty,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('faculty_id',$request->faculty);
            });
        })->when($request->program,function($query)use($request){
            return $query->whereHas('group',function($que)use($request){
                return $que->whereHas('studentgroup',function($que)use($request){
                    return $que->whereHas('groups',function($que)use($request){
                        return $que->whereHas('programgroup',function($que)use($request){
                            return $que->where('program_id',$request->program);
                        });
                    });
                });
            });
        })->when($session,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('academicsession_id',$request->academicsession);
            });
        })->when($request->publish,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('publish_status',$request->publish);
            });
        })->when($request->lecturer,function($query)use($request){
            return $query->where('lecturer_id',$request->lecturer);
        })->when($request->group,function($query)use($request){
            return $query->whereHas('group',function($que)use($request){
                return $que->whereHas('studentgroup',function($que)use($request){
                    return $que->whereHas('groups',function($que)use($request){
                        return $que->where('group_name',$request->group);
                    });
                });
            });
        })->when($request->course,function($query)use($request){
            return $query->where('subject_id',$request->course);
        })->when($request->room,function($query)use($request){
            return $query->where('room_id',$request->room);
        });

        // if($ttd){
        //     $db->whereIn('slot_date',$dates);
        // }

        $db->join('subject','timetable_details.subject_id','subject.id')
        ->join('class_activities','timetable_details.class_activity_id','class_activities.id')
        ->join('room','timetable_details.room_id','room.id')
        ->select('subject_id','day_id','class_activity_id','room_id','group_id','lecturer_id','subject.subject_code','subject.subject_name','class_activities.code','class_activities.name','room.name','room.code',
            DB::raw("(select d.start_time from slots d where d.id in (select min(b.slot_id) from timetable_details b where b.day_id=timetable_details.day_id and b.room_id=timetable_details.room_id and b.subject_id=timetable_details.subject_id and b.group_id=timetable_details.group_id)) as start_time"),
            DB::raw("(select e.end_time from slots e where e.id in (select max(c.slot_id) from timetable_details c where c.day_id=timetable_details.day_id and c.room_id=timetable_details.room_id and c.subject_id=timetable_details.subject_id and c.group_id=timetable_details.group_id)) as end_time")
        )->distinct();

        // dd($db->first()->group->studentgroup);
        $total = sizeof($db->get());
		$data = $db->offset($request->start)->limit($request->length)->orderby('day_id','ASC')->orderby('start_time')->get();

        return response()->json([
            'data' => $data ,
            'recordsTotal' =>  $total,
            'recordsFiltered' => $total,
            'draw' => $request->draw
        ]);
    }
    
    public function viewResult(Request $request){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $tdays = CalendarDay::all();
        $startdate = LecturerWeek::where('academic_session_id',$request->academicsession)->where('lecturer_week_name','Week 1')->select('lecturer_week_start_date')->first();
        $enddate = LecturerWeek::where('academic_session_id',$request->academicsession)->where('lecturer_week_name','Week 2')->select('lecturer_week_end_date')->first();
        $sdate = new Carbon($startdate->lecturer_week_start_date);
        $edate = new Carbon($enddate->lecturer_week_end_date);
                
        $datas = TimetableDetail::select('day_id','slot_id','subject_id','lecturer_id','room_id','group_id','class_activity_id')->distinct()
        ->whereBetween('slot_date',array($sdate,$edate))
        ->when($request->campus,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('campus_id',$request->campus);
            });
        })->when($request->faculty,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('faculty_id',$request->faculty);
            });
        })->when($request->program,function($query)use($request){
            return $query->whereHas('group',function($que)use($request){
                return $que->whereHas('studentgroup',function($que)use($request){
                    return $que->whereHas('groups',function($que)use($request){
                        return $que->whereHas('programgroup',function($que)use($request){
                            return $que->where('program_id',$request->program);
                        });
                    });
                });
            });
        })->when($request->academicsession,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('academicsession_id',$request->academicsession);
            });
        })->when($request->publish,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('publish_status',$request->publish);
            });
        })->when($request->lecturer,function($query)use($request){
            return $query->where('lecturer_id',$request->lecturer);
        })->when($request->group,function($query)use($request){
            return $query->whereHas('group',function($que)use($request){
                return $que->whereHas('studentgroup',function($que)use($request){
                    return $que->whereHas('groups',function($que)use($request){
                        return $que->where('group_name',$request->group);
                    });
                });
            });
        })->when($request->course,function($query)use($request){
            return $query->where('subject_id',$request->course);
        })->when($request->room,function($query)use($request){
            return $query->where('room_id',$request->room);
        })->orderby('day_id','ASC')
        ->orderby('group_id','ASC')
        ->orderby('slot_id','ASC');

        $slotDetails = TimetableDetail::when($request->campus,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('campus_id',$request->campus);
            });
        })->when($request->faculty,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('faculty_id',$request->faculty);
            });
        })->when($request->program,function($query)use($request){
            return $query->whereHas('group',function($que)use($request){
                return $que->whereHas('studentgroup',function($que)use($request){
                    return $que->whereHas('groups',function($que)use($request){
                        return $que->whereHas('programgroup',function($que)use($request){
                            return $que->where('program_id',$request->program);
                        });
                    });
                });
            });
        })->when($request->academicsession,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('academicsession_id',$request->academicsession);
            });
        })->when($request->publish,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('publish_status',$request->publish);
            });
        })->when($request->lecturer,function($query)use($request){
            return $query->where('lecturer_id',$request->lecturer);
        })->when($request->group,function($query)use($request){
            return $query->whereHas('group',function($que)use($request){
                return $que->whereHas('studentgroup',function($que)use($request){
                    return $que->whereHas('groups',function($que)use($request){
                        return $que->where('group_name',$request->group);
                    });
                });
            });
        })->when($request->course,function($query)use($request){
            return $query->where('subject_id',$request->course);
        })->when($request->room,function($query)use($request){
            return $query->where('room_id',$request->room);
        })->distinct()->select('slot_id')->get();

        $allslots = Slot::whereIn('id',$slotDetails)->distinct()->select('time_slot_id')->get();
        $slots = Slot::whereIn('time_slot_id',$allslots)->orderby('time_slot_id','ASC')->orderby('id','ASC')->get();
        $groups = ClassStudentGroup::with('groups')->whereIn('class_id',$datas->pluck('group_id'))->get();
        $rooms = Room::select('id','code','name')->whereIn('id',$datas->pluck('room_id'))->get();
        $subjects = Subject::select('id','subject_code','subject_name')->whereIn('id',$datas->pluck('subject_id'))->get();
        $classes = Class_::select('id','classes_name','classes_code')->whereIn('id',$datas->pluck('group_id'))->get();
        $activities = ClassActivity::select('id','code','name')->whereIn('id',$datas->pluck('class_activity_id'))->get();
        $lecturers = User::select('users_id','name')->whereIn('users_id',$datas->pluck('lecturer_id'))->get();
        $datas = $datas->get();
        $records[] = $this->sortProperData($datas);

        return response()->json([
            'arrClasses' => $classes,
            'arrRoom' => $rooms,
            'arrSubject' => $subjects,
            'slots' => $slots,
            'cday' => $tdays,
            'arrGroup' => $groups,
            'arrLecturer' => $lecturers,
            'arrActivity' => $activities,
            'arrdatas' => $records
        ]);
    }

    public function sortProperData($datas){        
        $records=[];
        $dayID = '';
        $courseID = '';
        $slotID = '';
        $lecturerID = '';
        $activityID = '';
        $roomID = '';
        $groupID = '';
        $subjectID = '';
        $endslot = '';
        $store = 0;
        foreach ($datas as $data){
            if ($dayID==''){
                $dayID = $data->day_id;
                $courseID = $data->timetable_courses_id;
                $slotID = $data->slot_id;
                $lecturerID = $data->lecturer_id;
                $activityID = $data->class_activity_id;
                $roomID = $data->room_id;
                $groupID = $data->group_id;
                $subjectID = $data->subject_id;
                $endslot = $data->slot_id;
            } else {
                if ($dayID != $data->day_id || $courseID != $data->timetable_courses_id || $lecturerID != $data->lecturer_id || $activityID != $data->class_activity_id || $roomID != $data->room_id || $groupID != $data->group_id || $subjectID != $data->subject_id){
                    $store = 1;
                } else {
                    $endslot = $data->slot_id;
                }
            }

            if ($store==1){
                $records[]=[
                    'day_id' => $dayID,
                    'timetable_courses_id' => $courseID,
                    'slot_id' => $slotID,
                    'endslot' => $endslot,
                    'lecturer_id' => $lecturerID,
                    'class_activity_id' => $activityID,
                    'room_id' => $roomID,
                    'group_id' => $groupID,
                    'subject_id' => $subjectID
                ];

                $dayID = $data->day_id;
                $courseID = $data->timetable_courses_id;
                $slotID = $data->slot_id;
                $lecturerID = $data->lecturer_id;
                $activityID = $data->class_activity_id;
                $roomID = $data->room_id;
                $groupID = $data->group_id;
                $subjectID = $data->subject_id;
                $endslot = $data->slot_id;
                $store = 0;
            }
        }

        $records[]=[
            'day_id' => $dayID,
            'timetable_courses_id' => $courseID,
            'slot_id' => $slotID,
            'endslot' => $endslot,
            'lecturer_id' => $lecturerID,
            'class_activity_id' => $activityID,
            'room_id' => $roomID,
            'group_id' => $groupID,
            'subject_id' => $subjectID
        ];

        return $records;
    }

    public function viewResultPDF(Request $request){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $objTitle = $request->resultviewpdfViewResultObjTitle;
        $objTitle2 = $request->resultviewpdfViewResultObjTitle2;
        $objTitle3 = $request->resultviewpdfViewResultObjTitle3;
        if($objTitle2=="Select Campus"){
            $objTitle2=null;
        }
        if($objTitle3=="Select Faculty"){
            $objTitle3=null;
        }
        $result = $request->viewPDFTable;

        $pdf = PDF::loadView('report.viewResultPDF', compact('result', 'objTitle', 'objTitle2', 'objTitle3'))
               ->setOptions(['margin-left'=>0, 'margin-right'=>0, 'margin-top'=>32], true);
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('Result View'.'.pdf');
        // return view('report.viewResultPDF', compact('result', 'objTitle', 'objTitle2', 'objTitle3'));
    }

    public function viewListPDF(Request $request){
        ini_set('memory_limit', '2048M');
        $objTitle = $request->pdfViewResultObjTitle;
        $objTitle2 = $request->pdfViewResultObjTitle2;
        $objTitle3 = $request->pdfViewResultObjTitle3;
        if($objTitle2=="Select Campus"){
            $objTitle2=null;
        }
        if($objTitle3=="Select Faculty"){
            $objTitle3=null;
        }
        $tdays = CalendarDay::all();
        $dates = [];
        $table = '';

        $ttd = TimetableDetail::select('slot_date')->where('day_id', 1)->orderby('slot_date', 'ASC')->first();
        $dates = TimetableDetail::where('slot_date', '>=', $ttd->slot_date)
        ->whereHas('timetable', function($query) use($request){
            return $query->where('academicsession_id', $request->pdfacademicsession);
        })
        ->orderby('slot_date', 'ASC')->distinct()->limit(5)->get(['slot_date']);

        $datas = TimetableDetail::with('room', 'group', 'lecturer', 'subject', 'classactivity')
        ->when($request->pdfcampus,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('campus_id',$request->pdfcampus);
            });
        })->when($request->pdffaculty,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('faculty_id',$request->pdffaculty);
            });
        })->when($request->pdfprogram,function($query)use($request){
            return $query->whereHas('group',function($que)use($request){
                return $que->whereHas('studentgroup',function($que)use($request){
                    return $que->whereHas('groups',function($que)use($request){
                        return $que->whereHas('programgroup',function($que)use($request){
                            return $que->where('program_id',$request->pdfprogram);
                        });
                    });
                });
            });
        })->when($request->pdfacademicsession,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('academicsession_id',$request->pdfacademicsession);
            });
        })->when($request->pdfpublish,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('publish_status',$request->pdfpublish);
            });
        })->when($request->pdflecturer,function($query)use($request){
            return $query->where('lecturer_id',$request->pdflecturer);
        })->when($request->pdfgroup,function($query)use($request){
            return $query->whereHas('group',function($que)use($request){
                return $que->whereHas('studentgroup',function($que)use($request){
                    return $que->whereHas('groups',function($que)use($request){
                        return $que->where('group_name',$request->pdfgroup);
                    });
                });
            });
        })->when($request->pdfcourse,function($query)use($request){
            return $query->where('subject_id',$request->pdfcourse);
        })->when($request->pdfroom,function($query)use($request){
            return $query->where('room_id',$request->pdfroom);
        })->whereIn('slot_date', $dates->pluck('slot_date')->toArray());

        $datas->join('subject','timetable_details.subject_id','subject.id')
        ->join('class_activities','timetable_details.class_activity_id','class_activities.id')
        ->join('room','timetable_details.room_id','room.id')
        ->select('slot_date','subject_id','day_id','class_activity_id','room_id','group_id','lecturer_id','subject.subject_code','subject.subject_name','class_activities.code','class_activities.name','room.name','room.code',
            DB::raw("(select d.start_time from slots d where d.id in (select min(b.slot_id) from timetable_details b where b.day_id=timetable_details.day_id and b.room_id=timetable_details.room_id and b.subject_id=timetable_details.subject_id and b.group_id=timetable_details.group_id)) as start_time"),
            DB::raw("(select e.end_time from slots e where e.id in (select max(c.slot_id) from timetable_details c where c.day_id=timetable_details.day_id and c.room_id=timetable_details.room_id and c.subject_id=timetable_details.subject_id and c.group_id=timetable_details.group_id)) as end_time")
        )->distinct();

        $datas=$datas->orderBy('day_id', 'ASC')->orderBy('start_time', 'ASC')->get();

        $slots = Slot::whereIn('id',$datas->pluck('slot_id')->toArray())->get();
        $student_groups = ClassStudentGroup::get();
        $groups = Group::orderBy('group_name', 'ASC')->get();
        // return view('report.viewListPDF', compact('datas', 'tdays', 'slots', 'ttd', 'dates', 'student_groups', 'groups', 'objTitle', 'objTitle2', 'objTitle3'));

        $program = Program::where('id',$request->pdfprogram)->first();
        $lecturer = User::where('users_id',$request->pdflecturer)->first();
        $studentgroup = Group::where('id',$request->pdfgroup)->first();
        $course = Subject::where('id',$request->pdfcourse)->first();
        $room = Room::where('id',$request->pdfroom)->first();

        $pdf = PDF::loadView('report.viewListPDF', compact('datas', 'tdays', 'slots', 'ttd', 'dates', 'student_groups', 'groups', 'objTitle', 'objTitle2', 'objTitle3','program','lecturer','studentgroup','course','room'))
            ->setOptions(['margin-left'=>0, 'margin-right'=>0, 'margin-top'=>32], true);
        $pdf->setPaper('A3', 'landscape');
        return $pdf->download('List View'.'.pdf');
    }

    public function viewResultExcel(Request $request){
        $objTitle = $request->resultviewexcelViewResultObjTitle;
        $objTitle2 = $request->resultviewexcelViewResultObjTitle2;
        $objTitle3 = $request->resultviewexcelViewResultObjTitle3;
        if($objTitle2=="Select Campus"){
            $objTitle2=null;
        }
        if($objTitle3=="Select Faculty"){
            $objTitle3=null;
        }
        $result = $request->viewExcelTable;
        return view('report.viewResultExcel', compact('result', 'objTitle', 'objTitle2', 'objTitle3'));
    }

    public function viewListExcel(Request $request){
        ini_set('memory_limit', '2048M');
        $objTitle = $request->excelViewResultObjTitle;
        $objTitle2 = $request->excelViewResultObjTitle2;
        $objTitle3 = $request->excelViewResultObjTitle3;
        if($objTitle2=="Select Campus"){
            $objTitle2=null;
        }
        if($objTitle3=="Select Faculty"){
            $objTitle3=null;
        }
        $tdays = CalendarDay::all();
        $dates = [];
        $table = '';

        $ttd = TimetableDetail::select('slot_date')->where('day_id', 1)->orderby('slot_date', 'ASC')->first();
        $dates = TimetableDetail::where('slot_date', '>=', $ttd->slot_date)
        ->whereHas('timetable', function($query) use($request){
            return $query->where('academicsession_id', $request->excelacademicsession);
        })
        ->orderby('slot_date', 'ASC')->distinct()->limit(5)->get(['slot_date']);

        $datas = TimetableDetail::with('room', 'group', 'lecturer', 'subject', 'classactivity')
        ->when($request->excelcampus,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('campus_id',$request->excelcampus);
            });
        })->when($request->excelfaculty,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('faculty_id',$request->excelfaculty);
            });
        })->when($request->excelprogram,function($query)use($request){
            return $query->whereHas('group',function($que)use($request){
                return $que->whereHas('studentgroup',function($que)use($request){
                    return $que->whereHas('groups',function($que)use($request){
                        return $que->whereHas('programgroup',function($que)use($request){
                            return $que->where('program_id',$request->excelprogram);
                        });
                    });
                });
            });
        })->when($request->excelacademicsession,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('academicsession_id',$request->excelacademicsession);
            });
        })->when($request->excelpublish,function($query)use($request){
            return $query->whereHas('timetable',function($que)use($request){
                return $que->where('publish_status',$request->excelpublish);
            });
        })->when($request->excellecturer,function($query)use($request){
            return $query->where('lecturer_id',$request->excellecturer);
        })->when($request->excelgroup,function($query)use($request){
            return $query->whereHas('group',function($que)use($request){
                return $que->whereHas('studentgroup',function($que)use($request){
                    return $que->whereHas('groups',function($que)use($request){
                        return $que->where('group_name',$request->excelgroup);
                    });
                });
            });
        })->when($request->excelcourse,function($query)use($request){
            return $query->where('subject_id',$request->excelcourse);
        })->when($request->excelroom,function($query)use($request){
            return $query->where('room_id',$request->excelroom);
        })->whereIn('slot_date', $dates->pluck('slot_date')->toArray());

        $datas->join('subject','timetable_details.subject_id','subject.id')
        ->join('class_activities','timetable_details.class_activity_id','class_activities.id')
        ->join('room','timetable_details.room_id','room.id')
        ->select('slot_date','subject_id','day_id','class_activity_id','room_id','group_id','lecturer_id','subject.subject_code','subject.subject_name','class_activities.code','class_activities.name','room.name','room.code',
            DB::raw("(select d.start_time from slots d where d.id in (select min(b.slot_id) from timetable_details b where b.day_id=timetable_details.day_id and b.room_id=timetable_details.room_id and b.subject_id=timetable_details.subject_id and b.group_id=timetable_details.group_id)) as start_time"),
            DB::raw("(select e.end_time from slots e where e.id in (select max(c.slot_id) from timetable_details c where c.day_id=timetable_details.day_id and c.room_id=timetable_details.room_id and c.subject_id=timetable_details.subject_id and c.group_id=timetable_details.group_id)) as end_time")
        )->distinct();

        $datas=$datas->orderBy('day_id', 'ASC')->orderBy('start_time', 'ASC')->get();
        $slots = Slot::whereIn('id',$datas->pluck('slot_id')->toArray())->get();
        $student_groups = ClassStudentGroup::get();
        $groups = Group::orderBy('group_name', 'ASC')->get();

        return view('report.viewListExcel', compact('datas', 'tdays', 'slots', 'ttd', 'dates', 'student_groups', 'groups', 'objTitle', 'objTitle2', 'objTitle3'));
    }

    public function viewKS(){
        $faculties = Zone::select('id','code','name')->orderby('code','ASC')->get();
        $ur = UserRole::where('role_id',5)->pluck('users_id');
        $lecturers = User::select('users_id','name','username')->whereIn('users_id',$ur)->orderby('name','ASC')->get();
        $academicsessions = AcademicSession::select('id','academic_session_name')->get();
        $campuses = Campus::select('id','code','name')->orderby('code','ASC')->get();
        return view('report.viewKSReport',compact('faculties','lecturers','academicsessions','campuses'));
    }

    public function listtimetableks(Request $request){
        $db = DB::table('lecturer_configs')
        ->join('users','lecturer_configs.lecturer_id','users.users_id')
        ->selectRaw('users.name as name, users.username as username, lecturer_configs.max_hour_day as max_hour_day, lecturer_configs.max_hour_week as max_hour_week, lecturer_configs.lecturer_id as lecturer_id, (select total from (select d.lecturer_id, (f.duration * COUNT(DISTINCT d.slot_id, d.group_id, d.day_id)) as total from timetable_details d, slots e, timeslot f, timetables g where d.slot_id=e.id and e.time_slot_id=f.id and g.timetables_id=d.timetables_id and g.academicsession_id=? group by d.lecturer_id, f.duration) g where lecturer_configs.lecturer_id=g.lecturer_id) as duration, users.grade as grade, (select CONCAT(i.lecturer_track_code, " (D: ", i.hour_per_day, ", W: ", i.hour_per_week,")") as woot from lecturer_track_config h, lecturer_tracks i where h.track_id=i.id and h.config_id=lecturer_configs.lecturer_configs_id) as acthour', [$request->academicsession])
        ->where('users.role_id','5')
        ->when($request->faculty, function($query) use($request){
            return $query->whereIn('users.users_id',function($query1) use ($request){
                $query1->select('user_roles.users_id')->from('user_roles')->where('user_roles.department_id',$request->faculty);
            });
        })
        ->when($request->campus, function($query) use($request){
            return $query->where('users.campus_id',$request->campus);
        })
        ->when($request->lecturer, function($query) use($request){
            return $query->where('lecturer_configs.lecturer_id',$request->lecturer);
        })->orderBy('users.name');

        $total = $db->count();
        $data = $db->offset($request->start)->limit($request->length)->get();

        return response()->json([
            'data' => $data ,
            'recordsTotal' =>  $total,
            'recordsFiltered' => $total ,
            'draw' => $request->draw
        ]);
    }

    public function exportKSPDF(Request $request){
        ini_set('memory_limit', '2048M');
        $objTitle = $request->pdfViewResultObjTitle;
        $objTitle2 = $request->pdfViewResultObjTitle2;
        $objTitle3 = $request->pdfViewResultObjTitle3;
        $objTitle4 = $request->pdfViewResultObjTitle4;
        if($objTitle2=="Select Campus"){
            $objTitle2=null;
        }
        if($objTitle3=="Select Faculty"){
            $objTitle3=null;
        }
        if($objTitle4=="Select Lecturer"){
            $objTitle4=null;
        }
        $db = DB::table('lecturer_configs')
        ->join('users','lecturer_configs.lecturer_id','users.users_id')
        ->selectRaw('users.name as name, users.username as username, lecturer_configs.max_hour_day as max_hour_day, lecturer_configs.max_hour_week as max_hour_week, lecturer_configs.lecturer_id as lecturer_id, (select total from (select d.lecturer_id, (f.duration * COUNT(DISTINCT d.slot_id, d.group_id, d.day_id)) as total from timetable_details d, slots e, timeslot f, timetables g where d.slot_id=e.id and e.time_slot_id=f.id and g.timetables_id=d.timetables_id and g.academicsession_id=? group by d.lecturer_id, f.duration) g where lecturer_configs.lecturer_id=g.lecturer_id) as duration, users.grade as grade, (select CONCAT(i.lecturer_track_code, " (D: ", i.hour_per_day, ", W: ", i.hour_per_week,")") as woot from lecturer_track_config h, lecturer_tracks i where h.track_id=i.id and h.config_id=lecturer_configs.lecturer_configs_id) as acthour', [$request->pdfacademicsession])
        ->where('users.role_id','5')

        ->when($request->pdffaculty, function($query) use($request){
            return $query->whereIn('users.users_id',function($query1) use ($request){
                $query1->select('user_roles.users_id')->from('user_roles')->where('user_roles.department_id',$request->pdffaculty);
            });
        })
        ->when($request->pdfcampus, function($query) use ($request){
            return $query->where('users.campus_id',$request->pdfcampus);
        })
        ->when($request->pdflecturer, function($query) use ($request){
            return $query->where('lecturer_configs.lecturer_id',$request->pdflecturer);
		})->orderBy('users.name');

        $datas = $db->get();

        $pdf = PDF::loadView('report.viewKSPDF', compact('datas', 'objTitle', 'objTitle2', 'objTitle3', 'objTitle4'))->setOptions(['margin-left'=>0, 'margin-right'=>0, 'margin-top'=>32], true);
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('Lecturer KS Hour'.'.pdf');
    }

    public function exportKSExcel(Request $request){
        ini_set('memory_limit', '2048M');
        $objTitle = $request->excelViewResultObjTitle;
        $objTitle2 = $request->excelViewResultObjTitle2;
        $objTitle3 = $request->excelViewResultObjTitle3;
        $objTitle4 = $request->excelViewResultObjTitle4;
        if($objTitle2=="Select Campus"){
            $objTitle2=null;
        }
        if($objTitle3=="Select Faculty"){
            $objTitle3=null;
        }
        if($objTitle4=="Select Lecturer"){
            $objTitle4=null;
        }
        $db = DB::table('lecturer_configs')
        ->join('users','lecturer_configs.lecturer_id','users.users_id')
        ->selectRaw('users.name as name, users.username as username, lecturer_configs.max_hour_day as max_hour_day, lecturer_configs.max_hour_week as max_hour_week, lecturer_configs.lecturer_id as lecturer_id, (select total from (select d.lecturer_id, (f.duration * COUNT(DISTINCT d.slot_id, d.group_id, d.day_id)) as total from timetable_details d, slots e, timeslot f, timetables g where d.slot_id=e.id and e.time_slot_id=f.id and g.timetables_id=d.timetables_id and g.academicsession_id=? group by d.lecturer_id, f.duration) g where lecturer_configs.lecturer_id=g.lecturer_id) as duration, users.grade as grade, (select CONCAT(i.lecturer_track_code, " (D: ", i.hour_per_day, ", W: ", i.hour_per_week,")") as woot from lecturer_track_config h, lecturer_tracks i where h.track_id=i.id and h.config_id=lecturer_configs.lecturer_configs_id) as acthour', [$request->excelacademicsession])
        ->where('users.role_id','5')

        ->when($request->excelfaculty, function($query) use($request){
            return $query->whereIn('users.users_id',function($query1) use ($request){
                $query1->select('user_roles.users_id')->from('user_roles')->where('user_roles.department_id',$request->excelfaculty);
            });
        })
        ->when($request->excelcampus, function($query) use ($request){
            return $query->where('users.campus_id',$request->excelcampus);
        })
        ->when($request->excellecturer, function($query) use ($request){
            return $query->where('lecturer_configs.lecturer_id',$request->excellecturer);
		})->orderBy('users.name');

        $datas = $db->get();
        return view('report.viewKSExcel', compact('datas', 'objTitle', 'objTitle2', 'objTitle3', 'objTitle4'));
    }
}
