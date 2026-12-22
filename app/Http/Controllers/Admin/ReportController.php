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
use App\Model\Building;
use App\Model\Level;
use App\Model\Room;
use App\Model\RoomType;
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

        $countQuery = (clone $db)
        ->select('timetable_details.subject_id','timetable_details.day_id','timetable_details.class_activity_id','timetable_details.room_id','timetable_details.group_id','timetable_details.lecturer_id')
        ->distinct();
        $total = DB::selectOne('select count(*) as aggregate from ('.$countQuery->toSql().') as count_query', $countQuery->getBindings())->aggregate;

        $db->join('subject','timetable_details.subject_id','subject.id')
        ->join('class_activities','timetable_details.class_activity_id','class_activities.id')
        ->join('room','timetable_details.room_id','room.id')
        ->leftJoinSub(
            DB::table('timetable_details')
                ->select('day_id','room_id','subject_id','group_id')
                ->selectRaw('MIN(slot_id) as min_slot_id, MAX(slot_id) as max_slot_id')
                ->groupBy('day_id','room_id','subject_id','group_id'),
            'slot_range',
            function ($join) {
                $join->on('slot_range.day_id','=','timetable_details.day_id')
                    ->on('slot_range.room_id','=','timetable_details.room_id')
                    ->on('slot_range.subject_id','=','timetable_details.subject_id')
                    ->on('slot_range.group_id','=','timetable_details.group_id');
            }
        )
        ->leftJoin('slots as start_slot','start_slot.id','=','slot_range.min_slot_id')
        ->leftJoin('slots as end_slot','end_slot.id','=','slot_range.max_slot_id')
        ->select('timetable_details.subject_id','timetable_details.day_id','timetable_details.class_activity_id','timetable_details.room_id','timetable_details.group_id','timetable_details.lecturer_id','subject.subject_code','subject.subject_name','class_activities.code as activity_code','class_activities.name as activity_name','room.name','room.code','start_slot.start_time as start_time','end_slot.end_time as end_time')
        ->distinct();

        // dd($db->first()->group->studentgroup);
		$data = $db->offset($this->datatableStart($request))->limit($this->datatableLength($request))->orderby('timetable_details.day_id','ASC')->orderby('start_time')->get();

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
        $weekQuery = LecturerWeek::where('academic_session_id',$request->academicsession);
        $startdate = (clone $weekQuery)->where('lecturer_week_name','Week 1')->select('lecturer_week_start_date')->first();
        $enddate = (clone $weekQuery)->where('lecturer_week_name','Week 2')->select('lecturer_week_end_date')->first();
        if (!$startdate) {
            $startdate = (clone $weekQuery)->whereNotNull('lecturer_week_start_date')->orderBy('lecturer_week_start_date','ASC')->select('lecturer_week_start_date')->first();
        }
        if (!$enddate) {
            $enddate = (clone $weekQuery)->whereNotNull('lecturer_week_end_date')->orderBy('lecturer_week_end_date','DESC')->select('lecturer_week_end_date')->first();
        }
        $sdate = $startdate ? new Carbon($startdate->lecturer_week_start_date) : null;
        $edate = $enddate ? new Carbon($enddate->lecturer_week_end_date) : null;
        if (!$sdate || !$edate) {
            $academicsession = AcademicSession::find($request->academicsession);
            if ($academicsession) {
                if (!$sdate && $academicsession->start_date) {
                    $sdate = new Carbon($academicsession->start_date);
                }
                if (!$edate && $academicsession->end_date) {
                    $edate = new Carbon($academicsession->end_date);
                }
            }
        }
                
        $datas = TimetableDetail::select('day_id','slot_id','subject_id','lecturer_id','room_id','group_id','class_activity_id')->distinct()
        ->when($sdate && $edate,function($query)use($sdate,$edate){
            return $query->whereBetween('slot_date',array($sdate,$edate));
        })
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
        })->distinct()->pluck('slot_id')->all();

        list($slots,$slotIdMap) = canonicalTimetableSlots($slotDetails);
        $groups = ClassStudentGroup::with('groups')->whereIn('class_id',$datas->pluck('group_id'))->get();
        $rooms = Room::select('id','code','name')->whereIn('id',$datas->pluck('room_id'))->get();
        $subjects = Subject::select('id','subject_code','subject_name')->whereIn('id',$datas->pluck('subject_id'))->get();
        $classes = Class_::select('id','classes_name','classes_code')->whereIn('id',$datas->pluck('group_id'))->get();
        $activities = ClassActivity::select('id','code','name')->whereIn('id',$datas->pluck('class_activity_id'))->get();
        $lecturers = User::select('users_id','name')->whereIn('users_id',$datas->pluck('lecturer_id'))->get();
        $datas = $datas->get()->map(function($row) use ($slotIdMap){
            $row->slot_id = $slotIdMap[$row->slot_id] ?? $row->slot_id;
            return $row;
        })->sortBy(function($row){
            return sprintf('%05d-%010d-%010d',$row->day_id,$row->group_id,$row->slot_id);
        })->values();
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
                if ($dayID != $data->day_id || $courseID != $data->timetable_courses_id || $lecturerID != $data->lecturer_id || $activityID != $data->class_activity_id || $roomID != $data->room_id || $groupID != $data->group_id || $subjectID != $data->subject_id || intval($data->slot_id) != (intval($endslot) + 1)){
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
        $db = $this->applyKsHourFilters($this->ksHourBaseQuery($request->academicsession), $request);
        $total = (clone $db)->count();
        $data = $db->offset($this->datatableStart($request))->limit($this->datatableLength($request))->get();
        $data = $this->appendKsWorkloadColumns($data);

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
        $db = $this->applyKsHourFilters($this->ksHourBaseQuery($request->pdfacademicsession), $request, 'pdf');
        $datas = $this->appendKsWorkloadColumns($db->get());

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
        $db = $this->applyKsHourFilters($this->ksHourBaseQuery($request->excelacademicsession), $request, 'excel');
        $datas = $this->appendKsWorkloadColumns($db->get());
        return view('report.viewKSExcel', compact('datas', 'objTitle', 'objTitle2', 'objTitle3', 'objTitle4'));
    }

    private function ksHourBaseQuery($sessionId)
    {
        $trackSub = DB::table('lecturer_track_config as ltc')
            ->join('lecturer_tracks as lt', 'lt.id', '=', 'ltc.track_id')
            ->selectRaw("ltc.config_id, GROUP_CONCAT(DISTINCT CONCAT(lt.lecturer_track_code, ' (D: ', lt.hour_per_day, ', W: ', lt.hour_per_week, ')') ORDER BY lt.lecturer_track_code SEPARATOR ', ') as acthour, GROUP_CONCAT(DISTINCT CONCAT(lt.lecturer_track_code, ' - ', lt.lecturer_track_name) ORDER BY lt.lecturer_track_code SEPARATOR ', ') as track_name")
            ->groupBy('ltc.config_id');

        $durationInner = DB::table('timetable_details as d')
            ->join('slots as e', 'd.slot_id', '=', 'e.id')
            ->join('timeslot as f', 'e.time_slot_id', '=', 'f.id')
            ->join('timetables as g', 'g.timetables_id', '=', 'd.timetables_id')
            ->where('g.academicsession_id', $sessionId)
            ->selectRaw('d.lecturer_id, f.duration, (f.duration * COUNT(DISTINCT d.slot_id, d.group_id, d.day_id)) as total_duration')
            ->groupBy('d.lecturer_id', 'f.duration');
        $durationSub = DB::query()->fromSub($durationInner, 'dur')
            ->selectRaw('dur.lecturer_id, SUM(dur.total_duration) as duration')
            ->groupBy('dur.lecturer_id');

        $sessionSub = DB::table('timetable_details as d')
            ->join('timetables as g', 'g.timetables_id', '=', 'd.timetables_id')
            ->where('g.academicsession_id', $sessionId)
            ->selectRaw('d.lecturer_id, COUNT(DISTINCT d.timetable_courses_id, d.day_id) as session_count')
            ->groupBy('d.lecturer_id');

        return DB::table('lecturer_configs')
            ->join('users', 'lecturer_configs.lecturer_id', '=', 'users.users_id')
            ->leftJoinSub($trackSub, 'trackinfo', function ($join) {
                $join->on('trackinfo.config_id', '=', 'lecturer_configs.lecturer_configs_id');
            })
            ->leftJoinSub($durationSub, 'durationinfo', function ($join) {
                $join->on('durationinfo.lecturer_id', '=', 'lecturer_configs.lecturer_id');
            })
            ->leftJoinSub($sessionSub, 'sessioninfo', function ($join) {
                $join->on('sessioninfo.lecturer_id', '=', 'lecturer_configs.lecturer_id');
            })
            ->selectRaw('users.name as name, users.username as username, lecturer_configs.max_hour_day as max_hour_day, lecturer_configs.max_hour_week as max_hour_week, lecturer_configs.lecturer_id as lecturer_id, durationinfo.duration as duration, COALESCE(sessioninfo.session_count, 0) as session_count, users.grade as grade, trackinfo.acthour as acthour, trackinfo.track_name as track')
            ->where('users.role_id', '5');
    }

    private function applyKsHourFilters($query, Request $request, $prefix = '')
    {
        $faculty = $request->input($prefix . 'faculty');
        $campus = $request->input($prefix . 'campus');
        $lecturer = $request->input($prefix . 'lecturer');

        return $query
            ->when($faculty, function($query) use($faculty){
                return $query->whereIn('users.users_id',function($query1) use ($faculty){
                    $query1->select('user_roles.users_id')->from('user_roles')->where('user_roles.department_id',$faculty);
                });
            })
            ->when($campus, function($query) use($campus){
                return $query->where('users.campus_id',$campus);
            })
            ->when($lecturer, function($query) use($lecturer){
                return $query->where('lecturer_configs.lecturer_id',$lecturer);
            })->orderBy('users.name');
    }

    private function appendKsWorkloadColumns($rows)
    {
        return $rows->map(function ($row) {
            $rawHours = $row->duration ? ((float) $row->duration / 60) : 0;
            $weeklyLimit = $row->max_hour_week !== null ? (float) $row->max_hour_week : null;
            $row->actual_hours = round($rawHours, 2);
            $row->session_count = (int) ($row->session_count ?? 0);
            $row->remaining_hours = $weeklyLimit !== null ? max(0, round($weeklyLimit - $rawHours, 2)) : 0;
            $row->over_limit = ($weeklyLimit !== null && $rawHours > $weeklyLimit) ? 'Y' : 'N';
            $row->track = $row->track ?: null;
            return $row;
        });
    }

    public function viewLecturerWorkload()
    {
        $academicsessions = AcademicSession::select('id','academic_session_name','start_date','end_date')->orderBy('academic_session_name')->get();
        $campuses = Campus::select('id','code','name')->orderBy('code')->get();
        $faculties = Zone::select('id','code','name')->orderBy('code')->get();
        $ur = UserRole::where('role_id',5)->pluck('users_id');
        $lecturers = User::select('users_id','name','username')->whereIn('users_id',$ur)->orderby('name','ASC')->get();
        $tracks = DB::table('lecturer_tracks')->select('id','lecturer_track_code','lecturer_track_name')->orderBy('lecturer_track_code')->get();
        $grades = DB::table('users')->where('role_id',5)->whereNotNull('grade')->where('grade','<>','')->distinct()->orderBy('grade')->pluck('grade');
        $weeks = LecturerWeek::select('id','academic_session_id','lecturer_week_name','lecturer_week_start_date','lecturer_week_end_date')
            ->whereNotNull('lecturer_week_start_date')
            ->whereNotNull('lecturer_week_end_date')
            ->orderBy('academic_session_id')
            ->orderBy('lecturer_week_start_date')
            ->get();
        return view('report.viewLecturerWorkload', compact('academicsessions','campuses','faculties','lecturers','tracks','grades','weeks'));
    }

    public function listLecturerWorkload(Request $request)
    {
        if (!$request->academicsession) {
            return response()->json(['data' => [], 'recordsTotal' => 0, 'recordsFiltered' => 0, 'draw' => $request->draw]);
        }

        $db = $this->lecturerWorkloadRowsQuery($request);
        $total = (clone $db)->count();
        $rows = $db->offset($this->datatableStart($request))->limit($this->datatableLength($request))->get();
        $rows = $this->appendLecturerWorkloadColumns($rows);

        return response()->json([
            'data' => $rows,
            'recordsTotal' => $total,
            'recordsFiltered' => $total,
            'draw' => $request->draw,
        ]);
    }

    public function exportLecturerWorkloadExcel(Request $request)
    {
        ini_set('memory_limit', '2048M');
        $rows = $this->appendLecturerWorkloadColumns($this->lecturerWorkloadRowsQuery($request)->get());
        [$title, $subtitle] = $this->lecturerWorkloadExportMeta($request);
        return response()->view('report.viewLecturerWorkloadExcel', compact('rows', 'title', 'subtitle'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="Lecturer Workload Report.xls"');
    }

    public function exportLecturerWorkloadPDF(Request $request)
    {
        ini_set('memory_limit', '2048M');
        $rows = $this->appendLecturerWorkloadColumns($this->lecturerWorkloadRowsQuery($request)->get());
        [$title, $subtitle] = $this->lecturerWorkloadExportMeta($request);
        $pdf = PDF::loadView('report.viewLecturerWorkloadPDF', compact('rows', 'title', 'subtitle'))
            ->setOptions(['margin-left' => 0, 'margin-right' => 0, 'margin-top' => 32], true);
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('Lecturer Workload Report.pdf');
    }

    private function lecturerWorkloadRowsQuery(Request $request)
    {
        [$startDate, $endDate] = $this->lecturerWorkloadDateRange($request, $request->academicsession);

        $trackSub = DB::table('lecturer_track_config as ltc')
            ->join('lecturer_tracks as lt', 'lt.id', '=', 'ltc.track_id')
            ->selectRaw("ltc.config_id, GROUP_CONCAT(DISTINCT CONCAT(lt.lecturer_track_code, ' - ', lt.lecturer_track_name) ORDER BY lt.lecturer_track_code SEPARATOR ', ') as track_name, GROUP_CONCAT(DISTINCT CONCAT('D: ', lt.hour_per_day, ', W: ', lt.hour_per_week) ORDER BY lt.lecturer_track_code SEPARATOR '; ') as track_hours")
            ->groupBy('ltc.config_id');

        $facultySub = DB::table('user_roles as ur')
            ->leftJoin('zone as z', 'z.id', '=', 'ur.department_id')
            ->where('ur.role_id', 5)
            ->whereNotNull('ur.department_id')
            ->selectRaw("ur.users_id, GROUP_CONCAT(DISTINCT CONCAT(z.code, ' - ', z.name) ORDER BY z.code SEPARATOR ', ') as faculty_name")
            ->groupBy('ur.users_id');

        $workloadBase = function () use ($request, $startDate, $endDate) {
            return DB::table('timetable_details as d')
                ->join('timetables as g', 'g.timetables_id', '=', 'd.timetables_id')
                ->where('g.academicsession_id', $request->academicsession)
                ->when($request->publish, function ($q) use ($request) {
                    return $q->where('g.publish_status', $request->publish);
                })
                ->when($startDate, function ($q) use ($startDate) {
                    return $q->where('d.slot_date', '>=', $startDate);
                })
                ->when($endDate, function ($q) use ($endDate) {
                    return $q->where('d.slot_date', '<=', $endDate);
                });
        };

        $durationInner = $workloadBase()
            ->join('slots as e', 'd.slot_id', '=', 'e.id')
            ->join('timeslot as f', 'e.time_slot_id', '=', 'f.id')
            ->selectRaw('d.lecturer_id, f.duration, (f.duration * COUNT(DISTINCT d.slot_id, d.group_id, d.day_id)) as total_duration')
            ->groupBy('d.lecturer_id', 'f.duration');
        $durationSub = DB::query()->fromSub($durationInner, 'dur')
            ->selectRaw('dur.lecturer_id, SUM(dur.total_duration) as duration')
            ->groupBy('dur.lecturer_id');

        $activitySub = $workloadBase()
            ->leftJoin('subject as sub', 'sub.id', '=', 'd.subject_id')
            ->leftJoin('classes as cl', 'cl.id', '=', 'd.group_id')
            ->selectRaw('d.lecturer_id, COUNT(DISTINCT d.timetable_courses_id, d.day_id) as session_count, COUNT(DISTINCT sub.id) as course_count, COUNT(DISTINCT cl.id) as class_count')
            ->groupBy('d.lecturer_id');

        $query = DB::table('lecturer_configs')
            ->join('users', 'lecturer_configs.lecturer_id', '=', 'users.users_id')
            ->leftJoin('campus as c', 'c.id', '=', 'users.campus_id')
            ->leftJoinSub($facultySub, 'facinfo', function ($join) {
                $join->on('facinfo.users_id', '=', 'users.users_id');
            })
            ->leftJoinSub($trackSub, 'trackinfo', function ($join) {
                $join->on('trackinfo.config_id', '=', 'lecturer_configs.lecturer_configs_id');
            })
            ->leftJoinSub($durationSub, 'durationinfo', function ($join) {
                $join->on('durationinfo.lecturer_id', '=', 'lecturer_configs.lecturer_id');
            })
            ->leftJoinSub($activitySub, 'activityinfo', function ($join) {
                $join->on('activityinfo.lecturer_id', '=', 'lecturer_configs.lecturer_id');
            })
            ->where('users.role_id', 5)
            ->selectRaw('users.name as name, users.username as username, users.grade as grade, users.users_id as lecturer_id, users.campus_id, c.code as campus_code, c.name as campus_name, facinfo.faculty_name as faculty_name, trackinfo.track_name as track_name, trackinfo.track_hours as track_hours, lecturer_configs.max_hour_day as max_hour_day, lecturer_configs.max_hour_week as max_hour_week, lecturer_configs.backtoback as backtoback, durationinfo.duration as duration, COALESCE(activityinfo.session_count, 0) as session_count, COALESCE(activityinfo.course_count, 0) as course_count, COALESCE(activityinfo.class_count, 0) as class_count');

        $this->applyLecturerWorkloadFilters($query, $request);

        return $query->orderBy('users.name');
    }

    private function applyLecturerWorkloadFilters($query, Request $request)
    {
        $campus = $request->campus;
        $faculty = $request->faculty;
        $lecturer = $request->lecturer;
        $trackGrade = (string) $request->track_grade;

        if ($campus) {
            $query->where('users.campus_id', $campus);
        }
        if ($faculty) {
            $query->whereIn('users.users_id', function ($q) use ($faculty) {
                $q->select('user_roles.users_id')->from('user_roles')->where('user_roles.department_id', $faculty);
            });
        }
        if ($lecturer) {
            $query->where('lecturer_configs.lecturer_id', $lecturer);
        }
        if (strpos($trackGrade, 'track_') === 0) {
            $trackId = substr($trackGrade, 6);
            $query->whereIn('lecturer_configs.lecturer_configs_id', function ($q) use ($trackId) {
                $q->select('config_id')->from('lecturer_track_config')->where('track_id', $trackId);
            });
        } elseif (strpos($trackGrade, 'grade_') === 0) {
            $query->where('users.grade', substr($trackGrade, 6));
        }

        return $query;
    }

    private function lecturerWorkloadDateRange(Request $request, $sessionId)
    {
        $start = $request->filled('start_date') ? $request->start_date : null;
        $end = $request->filled('end_date') ? $request->end_date : null;
        $week = null;

        if ($request->filled('week')) {
            $week = LecturerWeek::where('id', $request->week)
                ->where('academic_session_id', $sessionId)
                ->first();
            if ($week) {
                $start = $start ?: $week->lecturer_week_start_date->format('Y-m-d');
                $end = $end ?: $week->lecturer_week_end_date->format('Y-m-d');
            }
        }

        return [$start, $end, $week];
    }

    private function appendLecturerWorkloadColumns($rows)
    {
        return $rows->map(function ($row) {
            $rawHours = $row->duration ? ((float) $row->duration / 60) : 0;
            $weeklyLimit = $row->max_hour_week !== null ? (float) $row->max_hour_week : null;
            $row->actual_hours = round($rawHours, 2);
            $row->remaining_hours = $weeklyLimit !== null ? max(0, round($weeklyLimit - $rawHours, 2)) : 0;
            $row->over_limit = ($weeklyLimit !== null && $rawHours > $weeklyLimit) ? 'Y' : 'N';
            $row->session_count = (int) ($row->session_count ?? 0);
            $row->course_count = (int) ($row->course_count ?? 0);
            $row->class_count = (int) ($row->class_count ?? 0);
            $row->track = $row->track_name ?: null;
            $row->track_plan = null;
            if ($row->track_name) {
                $row->track_plan = $row->track_name . ($row->track_hours ? ' (' . $row->track_hours . ')' : '');
            }
            $row->faculty_name = $row->faculty_name ?: null;
            $row->campus_name = $row->campus_code
                ? trim($row->campus_code . ' - ' . $row->campus_name)
                : ($row->campus_name ?: null);
            return $row;
        });
    }

    private function lecturerWorkloadExportMeta(Request $request)
    {
        $session = AcademicSession::find($request->academicsession);
        [$startDate, $endDate, $week] = $this->lecturerWorkloadDateRange($request, $request->academicsession);
        $title = 'Lecturer Workload Report' . ($session ? ' - ' . $session->academic_session_name : '');
        $parts = [];
        if ($campus = Campus::find($request->campus)) {
            $parts[] = 'Campus: ' . trim($campus->code . ' - ' . $campus->name);
        }
        if ($faculty = Zone::find($request->faculty)) {
            $parts[] = 'Faculty: ' . trim($faculty->code . ' - ' . $faculty->name);
        }
        if ($request->lecturer && ($lecturer = DB::table('users')->where('users_id', $request->lecturer)->first())) {
            $parts[] = 'Lecturer: ' . trim($lecturer->name . ' - ' . $lecturer->username);
        }
        if ($request->track_grade) {
            $value = (string) $request->track_grade;
            if (strpos($value, 'track_') === 0) {
                $track = DB::table('lecturer_tracks')->where('id', substr($value, 6))->first();
                if ($track) {
                    $parts[] = 'Track: ' . trim($track->lecturer_track_code . ' - ' . $track->lecturer_track_name);
                }
            } elseif (strpos($value, 'grade_') === 0) {
                $parts[] = 'Grade: ' . substr($value, 6);
            }
        }
        if ($request->publish === 'Y') {
            $parts[] = 'Publish Status: Published';
        } elseif ($request->publish === 'N') {
            $parts[] = 'Publish Status: Unpublished';
        }
        if ($week) {
            $parts[] = 'Week: ' . $week->lecturer_week_name;
        }
        if ($startDate || $endDate) {
            $parts[] = 'Date Range: ' . ($startDate ?: '-') . ' to ' . ($endDate ?: '-');
        }
        return [$title, implode(' | ', $parts)];
    }

    public function viewRoomUtilisation()
    {
        $academicsessions = AcademicSession::select('id','academic_session_name','start_date','end_date')->orderBy('academic_session_name')->get();
        $campuses = Campus::select('id','code','name')->orderBy('code')->get();
        $faculties = Zone::select('id','code','name')->orderBy('code')->get();
        $buildings = Building::select('id','code','name','campus_id')->orderBy('code')->get();
        $levels = Level::select('id','code','name','building_id')->orderBy('code')->get();
        $roomtypes = RoomType::select('id','room_type_name')->orderBy('room_type_name')->get();
        $rooms = Room::select('id','code','name','building_id','level_id')->orderBy('code')->get();
        $weeks = LecturerWeek::select('id','academic_session_id','lecturer_week_name','lecturer_week_start_date','lecturer_week_end_date')
            ->whereNotNull('lecturer_week_start_date')
            ->whereNotNull('lecturer_week_end_date')
            ->orderBy('academic_session_id')
            ->orderBy('lecturer_week_start_date')
            ->get();
        return view('report.viewRoomUtilisation', compact('academicsessions','campuses','faculties','buildings','levels','roomtypes','rooms','weeks'));
    }

    public function listRoomUtilisation(Request $request)
    {
        $rows = $this->roomUtilisationRows($request);
        $total = $rows->count();
        $start = $this->datatableStart($request);
        $length = $this->datatableLength($request);
        $data = $rows->slice($start, $length)->values();

        return response()->json([
            'data' => $data,
            'recordsTotal' => $total,
            'recordsFiltered' => $total,
            'draw' => $request->draw,
        ]);
    }

    public function exportRoomUtilisationExcel(Request $request)
    {
        $rows = $this->roomUtilisationRows($request);
        [$title, $subtitle] = $this->roomUtilisationExportMeta($request);
        return response()->view('report.viewRoomUtilisationExcel', compact('rows', 'title', 'subtitle'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="Room Utilisation Report.xls"');
    }

    public function exportRoomUtilisationPDF(Request $request)
    {
        $rows = $this->roomUtilisationRows($request);
        [$title, $subtitle] = $this->roomUtilisationExportMeta($request);
        $pdf = PDF::loadView('report.viewRoomUtilisationPDF', compact('rows', 'title', 'subtitle'))
            ->setOptions(['margin-left' => 0, 'margin-right' => 0, 'margin-top' => 32], true);
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('Room Utilisation Report.pdf');
    }

    private function roomUtilisationRows(Request $request)
    {
        $sessionId = $request->academicsession;
        if (!$sessionId) {
            return collect();
        }

        $campus = $request->campus;
        $faculty = $request->faculty;
        $building = $request->building;
        $level = $request->level;
        $roomType = $request->room_type;
        $roomId = $request->room;
        $roomStatus = $request->room_status;
        $publish = $request->publish;

        $timetableIds = DB::table('timetables')
            ->where('academicsession_id', $sessionId)
            ->when($campus, function ($q) use ($campus) {
                return $q->where('campus_id', $campus);
            })
            ->when($faculty, function ($q) use ($faculty) {
                return $q->where('faculty_id', $faculty);
            })
            ->when($publish, function ($q) use ($publish) {
                return $q->where('publish_status', $publish);
            })
            ->pluck('timetables_id')
            ->all();

        if (empty($timetableIds)) {
            return collect();
        }

        [$startDate, $endDate] = $this->roomUtilisationDateRange($request, $sessionId);

        $roomSpaceIds = DB::table('timetable_spaces')
            ->whereIn('timetables_id', $timetableIds)
            ->select('room_id')
            ->distinct();

        $occupiedSlots = DB::table('timetable_details as d')
            ->join('slots as s', 'd.slot_id', '=', 's.id')
            ->join('timeslot as ts', 's.time_slot_id', '=', 'ts.id')
            ->join('calendar_day as cd', 'd.day_id', '=', 'cd.id')
            ->where('d.isActive', 'Y')
            ->whereIn('d.timetables_id', $timetableIds)
            ->when($startDate, function ($q) use ($startDate) {
                return $q->where('d.slot_date', '>=', $startDate);
            })
            ->when($endDate, function ($q) use ($endDate) {
                return $q->where('d.slot_date', '<=', $endDate);
            })
            ->select('d.room_id', 'd.slot_date', 'd.slot_id', 'd.day_id', 'cd.name as day_name', 'ts.duration')
            ->distinct();

        $occupancy = DB::query()->fromSub($occupiedSlots, 'occ')
            ->selectRaw('occ.room_id, COUNT(*) as scheduled_slots, COALESCE(SUM(occ.duration), 0) as scheduled_minutes')
            ->groupBy('occ.room_id');

        $meetings = DB::table('timetable_details as d')
            ->where('d.isActive', 'Y')
            ->whereIn('d.timetables_id', $timetableIds)
            ->when($startDate, function ($q) use ($startDate) {
                return $q->where('d.slot_date', '>=', $startDate);
            })
            ->when($endDate, function ($q) use ($endDate) {
                return $q->where('d.slot_date', '<=', $endDate);
            })
            ->select('d.room_id', 'd.timetable_courses_id', 'd.slot_date', 'd.group_id', 'd.subject_id', 'd.lecturer_id')
            ->distinct();

        $metrics = DB::query()->fromSub($meetings, 'met')
            ->selectRaw('met.room_id, COUNT(DISTINCT met.timetable_courses_id, met.slot_date) as sessions, COUNT(DISTINCT met.subject_id) as courses, COUNT(DISTINCT met.lecturer_id) as lecturers')
            ->groupBy('met.room_id');

        $classGroupCapacities = DB::table('class_student_groups as csg')
            ->join('group as g', 'g.id', '=', 'csg.group_id')
            ->select('csg.class_id', DB::raw('SUM(g.capacity) as student_capacity'))
            ->groupBy('csg.class_id');

        $capacities = DB::table('room_suitabilities as rs')
            ->join('suitability as su', 'su.id', '=', 'rs.suitability_id')
            ->select('rs.room_id', DB::raw('MAX(rs.capacity) as capacity'))
            ->groupBy('rs.room_id');

        $overflowSessions = DB::query()->fromSub($meetings, 'm')
            ->join('classes as c', 'c.id', '=', 'm.group_id')
            ->leftJoinSub($classGroupCapacities, 'cgc', function ($join) {
                $join->on('cgc.class_id', '=', 'c.id');
            })
            ->joinSub($capacities, 'cap', function ($join) {
                $join->on('cap.room_id', '=', 'm.room_id');
            })
            ->where('cap.capacity', '>', 0)
            ->whereRaw('CASE WHEN COALESCE(c.capacity, 0) >= COALESCE(cgc.student_capacity, 0) THEN COALESCE(c.capacity, 0) ELSE COALESCE(cgc.student_capacity, 0) END > cap.capacity')
            ->selectRaw('m.room_id, COUNT(DISTINCT m.timetable_courses_id, m.slot_date) as overflow_sessions')
            ->groupBy('m.room_id');

        $periods = DB::table('timetable_details as d')
            ->join('slots as s', 'd.slot_id', '=', 's.id')
            ->join('timeslot as ts', 's.time_slot_id', '=', 'ts.id')
            ->join('calendar_day as cd', 'd.day_id', '=', 'cd.id')
            ->where('d.isActive', 'Y')
            ->whereIn('d.timetables_id', $timetableIds)
            ->when($startDate, function ($q) use ($startDate) {
                return $q->where('d.slot_date', '>=', $startDate);
            })
            ->when($endDate, function ($q) use ($endDate) {
                return $q->where('d.slot_date', '<=', $endDate);
            })
            ->select('d.slot_date', 'd.slot_id', 'd.day_id', 'cd.name as day_name', 'ts.duration')
            ->distinct();

        $available = DB::query()->fromSub($periods, 'av')
            ->selectRaw('COUNT(*) as total_slots, COALESCE(SUM(av.duration), 0) as total_minutes')
            ->first();
        $availableSlots = (int) ($available->total_slots ?? 0);
        $availableMinutes = (int) ($available->total_minutes ?? 0);

        $rows = DB::table('room as r')
            ->joinSub($roomSpaceIds, 'tsp', function ($join) {
                $join->on('tsp.room_id', '=', 'r.id');
            })
            ->join('building as b', 'r.building_id', '=', 'b.id')
            ->leftJoin('level as l', 'r.level_id', '=', 'l.id')
            ->leftJoin('campus as c', 'b.campus_id', '=', 'c.id')
            ->leftJoin('room_types as rt', 'r.room_type_id', '=', 'rt.id')
            ->leftJoin('zone as f', function ($join) {
                $join->on('f.id', '=', DB::raw('COALESCE(r.faculty_id, b.zone_id)'));
            })
            ->leftJoinSub($occupancy, 'occ', function ($join) {
                $join->on('occ.room_id', '=', 'r.id');
            })
            ->leftJoinSub($metrics, 'met', function ($join) {
                $join->on('met.room_id', '=', 'r.id');
            })
            ->leftJoinSub($capacities, 'cap', function ($join) {
                $join->on('cap.room_id', '=', 'r.id');
            })
            ->leftJoinSub($overflowSessions, 'ovf', function ($join) {
                $join->on('ovf.room_id', '=', 'r.id');
            })
            ->when($campus, function ($q) use ($campus) {
                return $q->where('b.campus_id', $campus);
            })
            ->when($faculty, function ($q) use ($faculty) {
                return $q->whereRaw('COALESCE(r.faculty_id, b.zone_id) = ?', [$faculty]);
            })
            ->when($building, function ($q) use ($building) {
                return $q->where('r.building_id', $building);
            })
            ->when($level, function ($q) use ($level) {
                return $q->where('r.level_id', $level);
            })
            ->when($roomType, function ($q) use ($roomType) {
                return $q->where('r.room_type_id', $roomType);
            })
            ->when($roomId, function ($q) use ($roomId) {
                return $q->where('r.id', $roomId);
            })
            ->when($roomStatus, function ($q) use ($roomStatus) {
                return $q->where('r.isActive', $roomStatus);
            })
            ->select('r.id as room_id', 'r.code as room_code', 'r.name as room_name', 'rt.room_type_name', 'b.code as building_code', 'b.name as building_name', 'l.name as level_name', 'c.code as campus_code', 'c.name as campus_name', 'f.code as faculty_code', 'f.name as faculty_name')
            ->selectRaw('COALESCE(cap.capacity, 0) as capacity, COALESCE(occ.scheduled_slots, 0) as scheduled_slots, COALESCE(occ.scheduled_minutes, 0) as scheduled_minutes, COALESCE(met.sessions, 0) as sessions, COALESCE(met.courses, 0) as courses, COALESCE(met.lecturers, 0) as lecturers, COALESCE(ovf.overflow_sessions, 0) as overflow_sessions')
            ->orderBy('r.code', 'ASC')
            ->get();

        return $rows->map(function ($row) use ($availableSlots, $availableMinutes) {
            $scheduledMinutes = (int) $row->scheduled_minutes;
            $row->capacity = (int) $row->capacity;
            $row->scheduled_slots = (int) $row->scheduled_slots;
            $row->scheduled_hours = round($scheduledMinutes / 60, 2);
            $row->available_slots = $availableSlots;
            $row->available_hours = round($availableMinutes / 60, 2);
            $row->utilisation_percent = $availableMinutes > 0 ? round(($scheduledMinutes / $availableMinutes) * 100, 2) : 0;
            $row->sessions = (int) $row->sessions;
            $row->courses = (int) $row->courses;
            $row->lecturers = (int) $row->lecturers;
            $row->overflow_sessions = (int) $row->overflow_sessions;
            return $row;
        });
    }

    private function roomUtilisationDateRange(Request $request, $sessionId): array
    {
        $session = AcademicSession::find($sessionId);
        $start = $request->filled('start_date') ? $request->start_date : null;
        $end = $request->filled('end_date') ? $request->end_date : null;
        $week = null;

        if ($request->filled('week')) {
            $week = LecturerWeek::where('id', $request->week)
                ->where('academic_session_id', $sessionId)
                ->first();
            if ($week) {
                $start = $start ?: $week->lecturer_week_start_date->format('Y-m-d');
                $end = $end ?: $week->lecturer_week_end_date->format('Y-m-d');
            }
        }

        if (!$start || !$end) {
            $weekRange = DB::table('lecturer_week')
                ->where('academic_session_id', $sessionId)
                ->whereNotNull('lecturer_week_start_date')
                ->whereNotNull('lecturer_week_end_date')
                ->selectRaw('MIN(lecturer_week_start_date) as start_date, MAX(lecturer_week_end_date) as end_date')
                ->first();
            if ($weekRange && $weekRange->start_date) {
                $start = $start ?: $weekRange->start_date;
                $end = $end ?: $weekRange->end_date;
            }
            if ((!$start || !$end) && $session) {
                $start = $start ?: substr((string) $session->start_date, 0, 10);
                $end = $end ?: substr((string) $session->end_date, 0, 10);
            }
        }

        return [$start, $end, $week];
    }

    private function roomUtilisationExportMeta(Request $request)
    {
        $session = AcademicSession::find($request->academicsession);
        [$startDate, $endDate, $week] = $this->roomUtilisationDateRange($request, $request->academicsession);
        $title = 'Room Utilisation Report' . ($session ? ' - ' . $session->academic_session_name : '');
        $parts = [];
        if ($campus = Campus::find($request->campus)) {
            $parts[] = 'Campus: ' . trim($campus->code . ' - ' . $campus->name);
        }
        if ($faculty = Zone::find($request->faculty)) {
            $parts[] = 'Faculty: ' . trim($faculty->code . ' - ' . $faculty->name);
        }
        if ($building = Building::find($request->building)) {
            $parts[] = 'Building: ' . trim($building->code . ' - ' . $building->name);
        }
        if ($level = Level::find($request->level)) {
            $parts[] = 'Level: ' . trim($level->code . ' - ' . $level->name);
        }
        if ($roomType = RoomType::find($request->room_type)) {
            $parts[] = 'Room Type: ' . $roomType->room_type_name;
        }
        if ($room = Room::find($request->room)) {
            $parts[] = 'Room: ' . trim($room->code . ' - ' . $room->name);
        }
        if ($request->room_status === 'Y') {
            $parts[] = 'Room Status: Active';
        } elseif ($request->room_status === 'N') {
            $parts[] = 'Room Status: Inactive';
        }
        if ($request->publish === 'Y') {
            $parts[] = 'Publish Status: Published';
        } elseif ($request->publish === 'N') {
            $parts[] = 'Publish Status: Unpublished';
        }
        if ($week) {
            $parts[] = 'Week: ' . $week->lecturer_week_name;
        }
        if ($startDate || $endDate) {
            $parts[] = 'Date Range: ' . ($startDate ?: '-') . ' to ' . ($endDate ?: '-');
        }
        return [$title, implode(' | ', $parts)];
    }

    public function viewConflictReport()
    {
        $academicsessions = AcademicSession::select('id','academic_session_name','start_date','end_date')->orderBy('academic_session_name')->get();
        $campuses = Campus::select('id','code','name')->orderBy('code')->get();
        $faculties = Zone::select('id','code','name')->orderBy('code')->get();
        $timetables = DB::table('timetables')->select('timetables_id','name','academicsession_id','campus_id','faculty_id','publish_status')->orderBy('name')->get();
        $validationtypes = DB::table('validation_types')->orderBy('id')->get();
        $rooms = Room::select('id','code','name')->orderBy('code')->get();
        $lecturers = User::select('users_id','name','username')
            ->whereIn('users_id', function ($query) {
                $query->select('lecturer_id')->from('timetable_courses')->whereNotNull('lecturer_id')->distinct();
            })
            ->orderBy('name')->get();
        $classes = Class_::select('id','classes_code','classes_name')->orderBy('classes_code')->get();
        $studentgroups = Group::select('id','group_name')
            ->whereIn('id', function ($query) {
                $query->select('group_id')->from('class_student_groups');
            })
            ->orderBy('group_name')->orderBy('id')->get();
        $subjects = Subject::select('id','subject_code','subject_name')->orderBy('subject_code')->get();
        $days = CalendarDay::select('id','name')->orderBy('id')->get();
        return view('report.viewConflictReport', compact('academicsessions','campuses','faculties','timetables','validationtypes','rooms','lecturers','classes','studentgroups','subjects','days'));
    }

    public function listConflictReport(Request $request)
    {
        $draw = $request->draw;
        if (!$request->academicsession) {
            return response()->json(['data' => [], 'recordsTotal' => 0, 'recordsFiltered' => 0, 'draw' => $draw]);
        }

        $savedTotal = (clone $this->conflictSavedQuery($request))->count();
        $liveRows = $this->conflictLiveRows($request);
        $liveTotal = $liveRows->count();
        $total = $savedTotal + $liveTotal;
        $start = $this->datatableStart($request);
        $length = $this->datatableLength($request);
        $data = collect();

        if ($start < $savedTotal) {
            $take = min($length, $savedTotal - $start);
            $saved = $this->conflictSavedRowsQuery($request)->offset($start)->limit($take)->get();
            $saved = $this->enrichSavedConflictRows($saved);
            $data = $data->merge($saved);
            if ($data->count() < $length && $liveTotal > 0) {
                $data = $data->merge($liveRows->slice(0, $length - $data->count())->values());
            }
        } else {
            $liveStart = $start - $savedTotal;
            $data = $liveRows->slice($liveStart, $length)->values();
        }

        return response()->json([
            'data' => $data->values(),
            'recordsTotal' => $total,
            'recordsFiltered' => $total,
            'draw' => $draw,
        ]);
    }

    private function conflictSavedQuery(Request $request)
    {
        $query = DB::table('timetable_audits as a')
            ->join('timetable_courses as tc', 'tc.id', '=', 'a.timetable_courses_id')
            ->join('timetables as t', 't.timetables_id', '=', 'tc.timetable_id')
            ->join('timetable_details as d', function ($join) {
                $join->on('d.timetable_courses_id', '=', 'tc.id')
                    ->where('d.isActive', '=', 'Y');
            })
            ->where('t.academicsession_id', $request->academicsession);

        $this->applyConflictDetailFilters($query, $request);

        if ($request->filled('validation_type')) {
            $query->where('a.validation_types_id', $request->validation_type);
        }
        if ($request->input('show_only', 'Y') !== 'N') {
            $query->where('a.isConflict', 'Y');
        }

        return $query;
    }

    private function conflictSavedRowsQuery(Request $request)
    {
        return $this->conflictSavedQuery($request)
            ->select(
                'a.id as audit_id',
                'a.timetable_courses_id',
                'a.validation_types_id as validation_type_id',
                'a.remark',
                'a.isConflict as conflict_status',
                't.timetables_id',
                't.name as timetable_name',
                't.publish_status',
                't.academicsession_id',
                'd.day_id',
                'd.slot_date',
                'd.slot_id',
                'd.room_id',
                'd.lecturer_id',
                'd.group_id',
                'd.subject_id',
                'd.class_activity_id'
            );
    }

    private function enrichSavedConflictRows($rows)
    {
        if ($rows->isEmpty()) {
            return $rows;
        }

        $validationTypes = DB::table('validation_types')->get()->keyBy('id');
        $sessions = DB::table('academic_session')
            ->whereIn('id', $rows->pluck('academicsession_id')->unique()->all())
            ->pluck('academic_session_name', 'id');
        $days = DB::table('calendar_day')
            ->whereIn('id', $rows->pluck('day_id')->unique()->all())
            ->pluck('name', 'id');
        $slots = DB::table('slots')
            ->whereIn('id', $rows->pluck('slot_id')->unique()->all())
            ->get(['id', 'start_time', 'end_time'])
            ->keyBy('id');
        $subjects = DB::table('subject')
            ->whereIn('id', $rows->pluck('subject_id')->filter()->unique()->all())
            ->get(['id', 'subject_code', 'subject_name'])
            ->keyBy('id');
        $classIds = $rows->pluck('group_id')->filter()->unique()->all();
        $classes = $classIds
            ? DB::table('classes')->whereIn('id', $classIds)->get(['id', 'classes_code', 'classes_name'])->keyBy('id')
            : collect();
        $studentGroupNames = [];
        if ($classIds) {
            $links = DB::table('class_student_groups as csg')
                ->join('group as g', 'g.id', '=', 'csg.group_id')
                ->whereIn('csg.class_id', $classIds)
                ->select('csg.class_id', 'g.group_name')
                ->get();
            $groupNames = [];
            foreach ($links as $link) {
                $groupNames[$link->class_id][$link->group_name] = true;
            }
            foreach ($groupNames as $classId => $names) {
                ksort($names);
                $studentGroupNames[$classId] = implode(', ', array_keys($names));
            }
        }
        $lecturerIds = $rows->pluck('lecturer_id')->filter()->unique()->all();
        $lecturers = $lecturerIds
            ? DB::table('users')->whereIn('users_id', $lecturerIds)->get(['users_id', 'name', 'username'])->keyBy('users_id')
            : collect();
        $roomIds = $rows->pluck('room_id')->filter()->unique()->all();
        $rooms = $roomIds
            ? DB::table('room')->whereIn('id', $roomIds)->get(['id', 'code', 'name'])->keyBy('id')
            : collect();
        $activityIds = $rows->pluck('class_activity_id')->filter()->unique()->all();
        $activities = $activityIds
            ? DB::table('class_activities')->whereIn('id', $activityIds)->get(['id', 'name'])->keyBy('id')
            : collect();

        foreach ($rows as $row) {
            $validationType = $validationTypes->get($row->validation_type_id);
            $slot = $slots->get($row->slot_id);
            $subject = $subjects->get($row->subject_id);
            $class = $classes->get($row->group_id);
            $lecturer = $lecturers->get($row->lecturer_id);
            $room = $rooms->get($row->room_id);
            $activity = $activities->get($row->class_activity_id);

            $row->validation_name = $validationType->name ?? null;
            $row->validation_description = $validationType->description ?? null;
            $row->conflict_type = $this->conflictTypeLabel($row->validation_type_id, $row->validation_name);
            $row->conflict_status = $row->conflict_status === 'Y' ? 'Y' : 'N';
            $row->source = 'Saved audit result';
            $row->academic_session_name = $sessions[$row->academicsession_id] ?? null;
            $row->day_name = $days[$row->day_id] ?? null;
            $row->start_time = $slot->start_time ?? null;
            $row->end_time = $slot->end_time ?? null;
            $row->subject_code = $subject->subject_code ?? null;
            $row->subject_name = $subject->subject_name ?? null;
            $row->classes_code = $class->classes_code ?? null;
            $row->classes_name = $class->classes_name ?? null;
            $row->student_group_name = $studentGroupNames[$row->group_id] ?? null;
            $row->lecturer_name = $lecturer->name ?? null;
            $row->lecturer_username = $lecturer->username ?? null;
            $row->room_code = $room->code ?? null;
            $row->room_name = $room->name ?? null;
            $row->activity_name = $activity->name ?? null;
        }

        return $rows;
    }

    private function applyConflictDetailFilters($query, Request $request)
    {
        return $query
            ->when($request->campus, function ($q) use ($request) {
                return $q->where('t.campus_id', $request->campus);
            })
            ->when($request->faculty, function ($q) use ($request) {
                return $q->where('t.faculty_id', $request->faculty);
            })
            ->when($request->timetable, function ($q) use ($request) {
                return $q->where('t.timetables_id', $request->timetable);
            })
            ->when($request->publish, function ($q) use ($request) {
                return $q->where('t.publish_status', $request->publish);
            })
            ->when($request->day, function ($q) use ($request) {
                return $q->where('d.day_id', $request->day);
            })
            ->when($request->filled('start_date'), function ($q) use ($request) {
                return $q->where('d.slot_date', '>=', $request->start_date);
            })
            ->when($request->filled('end_date'), function ($q) use ($request) {
                return $q->where('d.slot_date', '<=', $request->end_date);
            })
            ->when($request->room, function ($q) use ($request) {
                return $q->where('d.room_id', $request->room);
            })
            ->when($request->lecturer, function ($q) use ($request) {
                return $q->where('d.lecturer_id', $request->lecturer);
            })
            ->when($request->course, function ($q) use ($request) {
                return $q->where('d.subject_id', $request->course);
            })
            ->when($request->class_group, function ($q) use ($request) {
                $value = (string) $request->class_group;
                if (strpos($value, 'class_') === 0) {
                    return $q->where('d.group_id', substr($value, 6));
                }
                if (strpos($value, 'group_') === 0) {
                    $groupId = substr($value, 6);
                    return $q->whereIn('d.group_id', function ($sub) use ($groupId) {
                        $sub->select('class_id')->from('class_student_groups')->where('group_id', $groupId);
                    });
                }
                return $q;
            });
    }

    private function classGroupNameSubquery()
    {
        return DB::table('class_student_groups as csg')
            ->join('group as g', 'g.id', '=', 'csg.group_id')
            ->selectRaw('csg.class_id, GROUP_CONCAT(DISTINCT g.group_name ORDER BY g.group_name SEPARATOR ", ") as student_group_name')
            ->groupBy('csg.class_id');
    }

    private function conflictLiveRows(Request $request)
    {
        $rows = collect();
        $selected = $request->filled('validation_type') ? (int) $request->validation_type : null;
        $wants = function ($id) use ($selected) {
            return !$selected || $selected === $id;
        };
        $validationNames = DB::table('validation_types')->pluck('name', 'id')->all();
        $needsDetailChecks = $wants(8) || $wants(9) || $wants(10) || $wants(11) || $wants(12);

        if ($needsDetailChecks) {
            $details = $this->conflictLiveDetailQuery($request)->get();
            $clashGroups = [];
            $groupClassIds = [];
            if ($request->class_group && strpos((string) $request->class_group, 'group_') === 0) {
                $groupId = substr((string) $request->class_group, 6);
                $groupClassIds = DB::table('class_student_groups')->where('group_id', $groupId)->pluck('class_id')->all();
            }
            $rowMatchesFilters = function ($item) use ($request, $groupClassIds) {
                if ($request->day && (int) $item->day_id !== (int) $request->day) {
                    return false;
                }
                if ($request->filled('start_date') && $item->slot_date < $request->start_date) {
                    return false;
                }
                if ($request->filled('end_date') && $item->slot_date > $request->end_date) {
                    return false;
                }
                if ($request->room && (int) $item->room_id !== (int) $request->room) {
                    return false;
                }
                if ($request->lecturer && $item->lecturer_id !== $request->lecturer) {
                    return false;
                }
                if ($request->course && (int) $item->subject_id !== (int) $request->course) {
                    return false;
                }
                if ($request->class_group) {
                    $value = (string) $request->class_group;
                    if (strpos($value, 'class_') === 0) {
                        if ((int) $item->group_id !== (int) substr($value, 6)) {
                            return false;
                        }
                    } elseif (strpos($value, 'group_') === 0) {
                        if (!in_array($item->group_id, $groupClassIds, false)) {
                            return false;
                        }
                    }
                }
                return true;
            };

            $addGroup = function ($validationId, $validationName, $label, $value, $detailIds) use (&$clashGroups) {
                $clashGroups[] = [
                    'validation_id' => $validationId,
                    'validation_name' => $validationName,
                    'label' => $label,
                    'value' => $value,
                    'detail_ids' => array_values(array_unique($detailIds)),
                ];
            };

            if ($wants(8)) {
                $groups = $details->filter(function ($d) {
                    return !empty($d->room_id);
                })->groupBy(function ($d) {
                    return $d->timetables_id . '|' . $d->slot_date . '|' . $d->slot_id . '|' . $d->room_id;
                });
                foreach ($groups as $items) {
                    if ($items->count() > 1) {
                        $addGroup(8, $validationNames[8] ?? 'classExist', 'Room', null, $items->pluck('detail_id')->all());
                    }
                }
            }

            if ($wants(9)) {
                $groups = $details->filter(function ($d) {
                    return !empty($d->lecturer_id);
                })->groupBy(function ($d) {
                    return $d->timetables_id . '|' . $d->slot_date . '|' . $d->slot_id . '|' . $d->lecturer_id;
                });
                foreach ($groups as $items) {
                    if ($items->count() > 1) {
                        $addGroup(9, $validationNames[9] ?? 'lecturerExist', 'Lecturer', null, $items->pluck('detail_id')->all());
                    }
                }
            }

            if ($wants(10)) {
                $groups = $details->filter(function ($d) {
                    return !empty($d->group_id);
                })->groupBy(function ($d) {
                    return $d->timetables_id . '|' . $d->slot_date . '|' . $d->slot_id . '|' . $d->group_id;
                });
                foreach ($groups as $items) {
                    if ($items->count() > 1) {
                        $addGroup(10, $validationNames[10] ?? 'groupExist', 'Class', null, $items->pluck('detail_id')->all());
                    }
                }
            }

            if ($wants(12) || $wants(11)) {
                $classGroupLinks = DB::table('class_student_groups as csg')
                    ->join('group as g', 'g.id', '=', 'csg.group_id')
                    ->select('csg.class_id', 'csg.group_id', 'g.group_name')
                    ->get()
                    ->groupBy('class_id');

                if ($wants(12)) {
                    $buckets = [];
                    foreach ($details as $detail) {
                        foreach ($classGroupLinks->get($detail->group_id, collect()) as $link) {
                            $key = $detail->timetables_id . '|' . $detail->slot_date . '|' . $detail->slot_id . '|' . $link->group_id;
                            if (!isset($buckets[$key])) {
                                $buckets[$key] = ['detail_ids' => [], 'classes' => [], 'name' => $link->group_name];
                            }
                            $buckets[$key]['detail_ids'][] = $detail->detail_id;
                            $buckets[$key]['classes'][$detail->group_id] = true;
                        }
                    }
                    foreach ($buckets as $bucket) {
                        if (count($bucket['classes']) > 1) {
                            $addGroup(12, $validationNames[12] ?? 'checkStudentGroup', 'Student group', $bucket['name'], $bucket['detail_ids']);
                        }
                    }
                }

                if ($wants(11)) {
                    $groupPrograms = DB::table('group_programs as gp')
                        ->join('program as p', 'p.id', '=', 'gp.program_id')
                        ->where('gp.isActive', 'Y')
                        ->select('gp.group_id', 'gp.program_id', 'p.program_name')
                        ->get()
                        ->groupBy('group_id');
                    $buckets = [];
                    foreach ($details as $detail) {
                        foreach ($classGroupLinks->get($detail->group_id, collect()) as $link) {
                            foreach ($groupPrograms->get($link->group_id, collect()) as $program) {
                                $key = $detail->timetables_id . '|' . $detail->slot_date . '|' . $detail->slot_id . '|' . $program->program_id;
                                if (!isset($buckets[$key])) {
                                    $buckets[$key] = ['detail_ids' => [], 'classes' => [], 'name' => $program->program_name];
                                }
                                $buckets[$key]['detail_ids'][] = $detail->detail_id;
                                $buckets[$key]['classes'][$detail->group_id] = true;
                            }
                        }
                    }
                    foreach ($buckets as $bucket) {
                        if (count($bucket['classes']) > 1) {
                            $addGroup(11, $validationNames[11] ?? 'checkProgram', 'Programme', $bucket['name'], $bucket['detail_ids']);
                        }
                    }
                }
            }

            if (!empty($clashGroups)) {
                $allDetailIds = collect($clashGroups)->pluck('detail_ids')->flatten()->unique()->values()->all();
                $fullDetails = $this->conflictLiveDetailInfoQuery($allDetailIds)->get()->keyBy('detail_id');
                foreach ($clashGroups as $group) {
                    $items = collect($group['detail_ids'])
                        ->map(function ($id) use ($fullDetails) {
                            return $fullDetails->get($id);
                        })
                        ->filter()
                        ->values();
                    if ($items->isEmpty()) {
                        continue;
                    }
                    $value = $group['value'];
                    if ($value === null) {
                        $first = $items->first();
                        if ($group['label'] === 'Room') {
                            $value = trim(($first->room_code ?: '') . ($first->room_name ? ' - ' . $first->room_name : '')) ?: ('ID ' . $first->room_id);
                        } elseif ($group['label'] === 'Lecturer') {
                            $value = $first->lecturer_name ?: $first->lecturer_id;
                        } else {
                            $value = trim(($first->classes_code ?: '') . ($first->classes_name ? ' - ' . $first->classes_name : '')) ?: ('ID ' . $first->group_id);
                        }
                    }
                    $this->appendLiveDuplicateRows($rows, $items, $group['validation_id'], $group['validation_name'], $group['label'], $value, $rowMatchesFilters);
                }
            }
        }

        if ($wants(6)) {
            $combined = $this->conflictCombinedRowsQuery($request)->get();
            foreach ($combined as $row) {
                $rows->push((object) [
                    'validation_type_id' => 6,
                    'conflict_type' => $this->conflictTypeLabel(6, $validationNames[6] ?? 'combineSubject'),
                    'validation_name' => $validationNames[6] ?? 'combineSubject',
                    'validation_description' => null,
                    'conflict_status' => 'Y',
                    'timetable_name' => $row->timetable_name,
                    'academic_session_name' => $row->academic_session_name,
                    'day_name' => $row->day_name,
                    'slot_date' => null,
                    'start_time' => $row->start_time,
                    'end_time' => $row->end_time,
                    'subject_code' => $row->subject_code,
                    'subject_name' => $row->subject_name,
                    'classes_code' => $row->classes_code,
                    'classes_name' => $row->classes_name,
                    'student_group_name' => null,
                    'lecturer_name' => $row->lecturer_name,
                    'lecturer_username' => null,
                    'room_code' => null,
                    'room_name' => null,
                    'activity_name' => null,
                    'remark' => $row->remark,
                    'source' => 'Saved audit result',
                ]);
            }
        }

        return $rows;
    }

    private function conflictLiveDetailQuery(Request $request)
    {
        $query = DB::table('timetable_details as d')
            ->join('timetables as t', 't.timetables_id', '=', 'd.timetables_id')
            ->where('t.academicsession_id', $request->academicsession)
            ->where('d.isActive', 'Y')
            ->when($request->campus, function ($q) use ($request) {
                return $q->where('t.campus_id', $request->campus);
            })
            ->when($request->faculty, function ($q) use ($request) {
                return $q->where('t.faculty_id', $request->faculty);
            })
            ->when($request->timetable, function ($q) use ($request) {
                return $q->where('t.timetables_id', $request->timetable);
            })
            ->when($request->publish, function ($q) use ($request) {
                return $q->where('t.publish_status', $request->publish);
            });

        return $query->select(
            'd.id as detail_id',
            'd.timetables_id',
            'd.slot_date',
            'd.slot_id',
            'd.room_id',
            'd.lecturer_id',
            'd.group_id'
        );
    }

    private function conflictLiveDetailInfoQuery(array $detailIds)
    {
        return DB::table('timetable_details as d')
            ->join('timetables as t', 't.timetables_id', '=', 'd.timetables_id')
            ->join('academic_session as sess', 'sess.id', '=', 't.academicsession_id')
            ->join('calendar_day as cd', 'cd.id', '=', 'd.day_id')
            ->join('slots as s', 's.id', '=', 'd.slot_id')
            ->leftJoin('subject as sub', 'sub.id', '=', 'd.subject_id')
            ->leftJoin('classes as cl', 'cl.id', '=', 'd.group_id')
            ->leftJoinSub($this->classGroupNameSubquery(), 'cgn', function ($join) {
                $join->on('cgn.class_id', '=', 'cl.id');
            })
            ->leftJoin('users as u', 'u.users_id', '=', 'd.lecturer_id')
            ->leftJoin('room as r', 'r.id', '=', 'd.room_id')
            ->leftJoin('class_activities as ca', 'ca.id', '=', 'd.class_activity_id')
            ->whereIn('d.id', $detailIds)
            ->select(
                'd.id as detail_id',
                'd.timetable_courses_id',
                'd.timetables_id',
                'd.slot_date',
                'd.day_id',
                'd.slot_id',
                'd.room_id',
                'd.lecturer_id',
                'd.group_id',
                'd.subject_id',
                't.name as timetable_name',
                't.publish_status',
                'sess.academic_session_name',
                'cd.name as day_name',
                's.start_time',
                's.end_time',
                'sub.subject_code',
                'sub.subject_name',
                'cl.classes_code',
                'cl.classes_name',
                'cgn.student_group_name',
                'u.name as lecturer_name',
                'u.username as lecturer_username',
                'r.code as room_code',
                'r.name as room_name',
                'ca.name as activity_name'
            );
    }

    private function appendLiveDuplicateRows(&$rows, $items, $validationId, $validationName, $label, $value, $rowFilter = null)
    {
        $descriptions = $items->map(function ($item) {
            $course = trim(($item->subject_code ?: '') . ($item->subject_name ? ' - ' . $item->subject_name : ''));
            $class = trim(($item->classes_code ?: '') . ($item->classes_name ? ' - ' . $item->classes_name : ''));
            return trim(($course ?: 'Course') . ' / ' . ($class ?: 'Class'));
        })->unique()->values()->all();
        $remark = $label . ' ' . $value . ' has ' . $items->count() . ' bookings in this slot: '
            . implode(', ', array_slice($descriptions, 0, 4)) . (count($descriptions) > 4 ? ' ...' : '');

        foreach ($items as $item) {
            if ($rowFilter && !$rowFilter($item)) {
                continue;
            }
            $rows->push($this->conflictRowFromDetail($item, $validationId, $validationName, $remark));
        }
    }

    private function conflictRowFromDetail($detail, $validationId, $validationName, $remark)
    {
        return (object) [
            'validation_type_id' => $validationId,
            'conflict_type' => $this->conflictTypeLabel($validationId, $validationName),
            'validation_name' => $validationName,
            'validation_description' => null,
            'conflict_status' => 'Y',
            'timetable_name' => $detail->timetable_name,
            'academic_session_name' => $detail->academic_session_name,
            'day_name' => $detail->day_name,
            'slot_date' => $detail->slot_date,
            'start_time' => $detail->start_time,
            'end_time' => $detail->end_time,
            'subject_code' => $detail->subject_code,
            'subject_name' => $detail->subject_name,
            'classes_code' => $detail->classes_code,
            'classes_name' => $detail->classes_name,
            'student_group_name' => $detail->student_group_name,
            'lecturer_name' => $detail->lecturer_name,
            'lecturer_username' => $detail->lecturer_username,
            'room_code' => $detail->room_code,
            'room_name' => $detail->room_name,
            'activity_name' => $detail->activity_name,
            'remark' => $remark,
            'source' => 'Current timetable clash',
        ];
    }

    private function conflictCombinedRowsQuery(Request $request)
    {
        return DB::table('timetable_constraint_subject_groups as tcsg')
            ->join('timetable_courses as tc', 'tc.id', '=', 'tcsg.timetable_courses_id')
            ->join('timetables as t', 't.timetables_id', '=', 'tc.timetable_id')
            ->join('academic_session as sess', 'sess.id', '=', 't.academicsession_id')
            ->join('calendar_day as cd', 'cd.id', '=', 'tcsg.day_id')
            ->join('slots as s', 's.id', '=', 'tcsg.slot_id')
            ->leftJoin('subject as sub', 'sub.id', '=', 'tc.subject_id')
            ->leftJoin('classes as cl', 'cl.id', '=', 'tc.group_id')
            ->leftJoin('users as u', 'u.users_id', '=', 'tc.lecturer_id')
            ->where('tcsg.status', 1)
            ->where('t.academicsession_id', $request->academicsession)
            ->when($request->campus, function ($q) use ($request) {
                return $q->where('t.campus_id', $request->campus);
            })
            ->when($request->faculty, function ($q) use ($request) {
                return $q->where('t.faculty_id', $request->faculty);
            })
            ->when($request->timetable, function ($q) use ($request) {
                return $q->where('t.timetables_id', $request->timetable);
            })
            ->when($request->publish, function ($q) use ($request) {
                return $q->where('t.publish_status', $request->publish);
            })
            ->when($request->day, function ($q) use ($request) {
                return $q->where('tcsg.day_id', $request->day);
            })
            ->when($request->lecturer, function ($q) use ($request) {
                return $q->where('tc.lecturer_id', $request->lecturer);
            })
            ->when($request->course, function ($q) use ($request) {
                return $q->where('tc.subject_id', $request->course);
            })
            ->when($request->class_group, function ($q) use ($request) {
                $value = (string) $request->class_group;
                if (strpos($value, 'class_') === 0) {
                    return $q->where('tc.group_id', substr($value, 6));
                }
                if (strpos($value, 'group_') === 0) {
                    $groupId = substr($value, 6);
                    return $q->whereIn('tc.group_id', function ($sub) use ($groupId) {
                        $sub->select('class_id')->from('class_student_groups')->where('group_id', $groupId);
                    });
                }
                return $q;
            })
            ->select(
                't.name as timetable_name',
                'sess.academic_session_name',
                'cd.name as day_name',
                's.start_time',
                's.end_time',
                'sub.subject_code',
                'sub.subject_name',
                'cl.classes_code',
                'cl.classes_name',
                'u.name as lecturer_name',
                'tcsg.reason as remark'
            );
    }

    private function conflictTypeLabel($validationId, $validationName = null)
    {
        $labels = [
            1 => 'Exceeds weekly lecture hours',
            2 => 'Exceeds daily lecture hours',
            3 => 'Weekend slot',
            4 => 'Same subject / group / activity repeated on same day',
            5 => 'Recess-time violation',
            6 => 'Combined-subject clash',
            7 => 'Back-to-back lecturer issue',
            8 => 'Room already booked in same slot',
            9 => 'Lecturer already booked in same slot',
            10 => 'Class / group already booked in same slot',
            11 => 'Programme clash',
            12 => 'Student group clash',
            13 => 'Class activity clash',
            14 => 'Back-to-back lecturer classes in different zones / buildings',
            15 => 'Back-to-back student group classes in different zones / buildings',
        ];
        return $labels[(int) $validationId] ?? ($validationName ?: 'Conflict');
    }
}
