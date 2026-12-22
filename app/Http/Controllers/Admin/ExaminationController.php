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
use Illuminate\Validation\ValidationException;
use PDF;

class ExaminationController extends Controller
{
    public function index()
    {
        return view('examinationschedule.viewexaminationschedule');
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

        $startDate = Carbon::createFromFormat('d/m/Y', $request->start_date)->startOfDay();
        $endDate = Carbon::createFromFormat('d/m/Y', $request->end_date)->startOfDay();
        if ($endDate->lt($startDate)) {
            throw ValidationException::withMessages([
                'end_date' => 'End date cannot be less than start date.',
            ]);
        }

        $exam = new Examination;
        $exam->examinations_id = generateId('ET','examinations','examinations_id');
        $exam->name = $request->name;
        $exam->description = $request->description;
        $exam->program_id = $request->program;
        $exam->academic_calendar_activity_id = $request->academic;
        $exam->campus_id = $request->campus;
        $exam->start_date = $startDate;
        $exam->end_date = $endDate;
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
        $roomNames = Room::orderBy('name')->pluck('name','id');
        return view('examinationschedule.editexaminationschedule', compact('exam','examcourses','campus','subjects','timeslots','slots','programs','roomNames'));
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

        $startDate = Carbon::createFromFormat('d/m/Y', $request->start_date)->startOfDay();
        $endDate = Carbon::createFromFormat('d/m/Y', $request->end_date)->startOfDay();
        if ($endDate->lt($startDate)) {
            throw ValidationException::withMessages([
                'end_date' => 'End date cannot be less than start date.',
            ]);
        }

        $exam = Examination::find(decrypt($id));
        $exam->name = $request->name;
        $exam->description = $request->description;
        $exam->program_id = $request->program;
        $exam->academic_calendar_activity_id = $request->academic;
        $exam->campus_id = $request->campus;
        $exam->start_date = $startDate;
        $exam->end_date = $endDate;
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
        if ($request->has('stream')) {
            return response()->stream(function() use ($request) {
                @ini_set('zlib.output_compression', '0');
                $emit = function($payload) {
                    echo json_encode($payload) . "\n";
                    if (ob_get_level() > 0) {
                        @ob_flush();
                    }
                    flush();
                };
                try {
                    $result = $this->runGenerate($request, $emit);
                    $emit(array_merge(array('type' => 'done'), $result));
                } catch (\Throwable $e) {
                    $emit(array(
                        'type' => 'done',
                        'success' => false,
                        'remark' => $e->getMessage(),
                        'errors' => array($e->getMessage()),
                        'summary' => $this->emptyGenerateSummary(),
                    ));
                }
            }, 200, array(
                'Content-Type' => 'application/x-ndjson; charset=UTF-8',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'X-Accel-Buffering' => 'no',
            ));
        }
        $result = $this->runGenerate($request);
        if (!$result['success']) {
            return response()->json(array(
                'message' => $result['remark'],
                'errors' => $result['errors'],
                'summary' => isset($result['summary']) ? $result['summary'] : $this->emptyGenerateSummary(),
            ), isset($result['status']) ? $result['status'] : 422);
        }
        return response()->json($result);
    }

    private function generateFailure($errors, $remark = null, $status = 422, $summary = null){
        return array(
            'success' => false,
            'remark' => $remark ? $remark : $errors[0],
            'errors' => $errors,
            'status' => $status,
            'summary' => $summary ? $summary : $this->emptyGenerateSummary(),
        );
    }

    private function emptyGenerateSummary(){
        return array(
            'total' => 0,
            'processed' => 0,
            'successful' => 0,
            'unsuccessful' => 0,
            'pending' => 0,
            'retry' => false,
            'reasons' => array(),
            'unscheduled' => array(),
        );
    }

    private function buildExamGenerateSummary($examId, $totalCourses, $processed, $alreadyScheduledCount = 0, $retry = false){
        $scheduled = ExaminationCourse::where('examinations_id', '=', $examId)->where('status', '=', 1)->count();
        $successful = max(0, (int) $scheduled - (int) $alreadyScheduledCount);
        $reasons = ExaminationCourse::where('examinations_id', '=', $examId)
            ->where('status', '=', 0)
            ->whereNotNull('reason')
            ->select('reason', DB::raw('count(*) as total'))
            ->groupBy('reason')
            ->orderByDesc('total')
            ->orderBy('reason')
            ->get()
            ->map(function($reasonRow){
                return array('reason' => $reasonRow->reason, 'count' => (int) $reasonRow->total);
            })
            ->all();
        $unscheduled = ExaminationCourse::where('examination_courses.examinations_id', '=', $examId)
            ->where('examination_courses.status', '=', 0)
            ->leftJoin('subject', 'examination_courses.subject_id', '=', 'subject.id')
            ->leftJoin('subject_exam_papers', 'examination_courses.subject_exam_papers_id', '=', 'subject_exam_papers.id')
            ->select('examination_courses.examination_course_id', 'examination_courses.reason', 'subject.subject_code', 'subject.subject_name', 'subject_exam_papers.paper_code', 'subject_exam_papers.paper_name')
            ->orderBy('examination_courses.examination_course_id')
            ->get()
            ->map(function($row){
                $subjectLabel = $row->subject_code ? $row->subject_code : $row->subject_name;
                $paperLabel = $row->paper_code ? $row->paper_code : $row->paper_name;
                $parts = array();
                if ($subjectLabel) {
                    $parts[] = $subjectLabel;
                }
                if ($paperLabel) {
                    $parts[] = $paperLabel;
                }
                $name = count($parts) > 0 ? implode(' - ', $parts) : 'Exam paper '.$row->examination_course_id;
                return array('name' => $name, 'reason' => $row->reason);
            })
            ->all();
        $unscheduledGroups = array();
        foreach ($unscheduled as $item) {
            $label = $item['reason'] ? $item['reason'] : 'No reason recorded';
            if (!isset($unscheduledGroups[$label])) {
                $unscheduledGroups[$label] = array('reason' => $label, 'count' => 0, 'names' => array());
            }
            $unscheduledGroups[$label]['count']++;
            $unscheduledGroups[$label]['names'][] = $item['name'];
        }
        $unscheduled = array_values($unscheduledGroups);
        return array(
            'total' => (int) $totalCourses,
            'processed' => (int) $processed,
            'successful' => $successful,
            'unsuccessful' => max(0, (int) $totalCourses - (int) $scheduled),
            'pending' => max(0, (int) $totalCourses - (int) $alreadyScheduledCount),
            'retry' => (bool) $retry,
            'reasons' => $reasons,
            'unscheduled' => $unscheduled,
        );
    }

    private function checkGeneratePrerequisites($exam){
        $errors = array();

        $totalCourses = ExaminationCourse::where('examinations_id', '=', $exam->examinations_id)->count();
        if ($totalCourses == 0) {
            $errors[] = 'No exam papers found in this examination timetable. Add at least one subject with an active exam paper before generating.';
        }

        $slotDetails = collect();
        if (empty($exam->exam_time_slot_id)) {
            $errors[] = 'No exam time slot is set for this timetable. Choose an exam time slot in the timetable settings.';
        } else {
            $examSlot = ExamTimeSlot::find($exam->exam_time_slot_id);
            if (!$examSlot) {
                $errors[] = 'The exam time slot for this timetable does not exist. Choose a valid exam time slot in the timetable settings.';
            } elseif ($examSlot->isActive !== 'Y') {
                $errors[] = 'The exam time slot "'.$examSlot->name.'" is inactive. Activate it in Exam Time Slot or choose another exam time slot.';
            } else {
                $slotDetails = ExamTimeSlotDetail::where('exam_time_slots_id', '=', $exam->exam_time_slot_id)->get();
                if ($slotDetails->isEmpty()) {
                    $errors[] = 'Exam time slot "'.$examSlot->name.'" has no time details. Add the exam days and start times in Exam Time Slot before generating.';
                }
            }
        }

        $campusRooms = collect();
        if (empty($exam->campus_id)) {
            $errors[] = 'No campus is set for this timetable. Choose a campus in the timetable settings.';
        } else {
            $campus = Campus::find($exam->campus_id);
            if (!$campus) {
                $errors[] = 'The campus for this timetable does not exist. Choose a valid campus in the timetable settings.';
            } elseif ($campus->isActive !== 'Y') {
                $errors[] = 'The campus "'.$campus->name.'" is inactive. Activate it or choose another campus in the timetable settings.';
            } else {
                $campusRooms = $this->getCampusRooms($exam->campus_id);
                if ($campusRooms->isEmpty()) {
                    $errors[] = 'No active room exists for '.$campus->code.' - '.$campus->name.'. Add rooms for this campus in Room before generating.';
                }
            }
        }

        if (!$exam->start_date || !$exam->end_date) {
            $errors[] = 'The start date or end date is missing. Set the exam date range in the timetable settings.';
        } elseif ($exam->start_date->gt($exam->end_date)) {
            $errors[] = 'The start date is after the end date. Fix the exam date range in the timetable settings.';
        } elseif ($slotDetails->isNotEmpty()) {
            $excludedDays = DB::table('exam_slot_weekends')
                ->where('exam_time_slot_id', '=', $exam->exam_time_slot_id)
                ->pluck('weekend_id')
                ->map(function ($day) {
                    return (int) $day;
                })
                ->all();
            $slotDays = $slotDetails->pluck('day_id')->map(function ($day) {
                return (int) $day;
            })->all();
            $usableDates = 0;
            foreach (getDatesFromRange($exam->start_date->format('Y-m-d'), $exam->end_date->format('Y-m-d')) as $date) {
                $timestamp = strtotime($date);
                if ($timestamp === false) {
                    continue;
                }
                $dayId = (int) date('N', $timestamp);
                if (in_array($dayId, $excludedDays, true)) {
                    continue;
                }
                if (!in_array($dayId, $slotDays, true)) {
                    continue;
                }
                $usableDates++;
            }
            if ($usableDates == 0) {
                $errors[] = 'No usable exam dates in the range '.$exam->start_date->format('d/m/Y').' to '.$exam->end_date->format('d/m/Y').'. Check the exam time slot days and the weekend exclusions in Exam Time Slot.';
            }
        }

        return array($errors, $slotDetails, $totalCourses, $campusRooms);
    }

    private function getCampusRooms($campusId){
        return Room::where('room.isActive', '=', 'Y')
            ->whereHas('building', function ($query) use ($campusId) {
                return $query->where('campus_id', $campusId)
                    ->whereHas('zone', function ($query) use ($campusId) {
                        return $query->whereHas('zonecampus', function ($query) use ($campusId) {
                            return $query->where('campus_id', $campusId);
                        });
                    });
            })
            ->orderBy('room.id')
            ->get(['room.id', 'room.code', 'room.name']);
    }

    private function runGenerate(Request $request, $onProgress = null){
        $retry = filter_var($request->input('retry', false), FILTER_VALIDATE_BOOLEAN);
        set_time_limit(0);
        $exam = Examination::find(decrypt($request->id));

        if (!$exam) {
            return $this->generateFailure(array('Examination timetable not found.'), 'Examination timetable not found.', 404);
        }

        $alreadyScheduledCount = $retry
            ? ExaminationCourse::where('examinations_id', '=', $exam->examinations_id)->where('status', '=', 1)->count()
            : 0;

        list($errors, $slotDetails, $totalCourses, $campusRooms) = $this->checkGeneratePrerequisites($exam);
        if (count($errors) > 0) {
            return $this->generateFailure(
                $errors,
                'Cannot generate examination schedule. Please complete the required data.',
                422,
                $this->buildExamGenerateSummary($exam->examinations_id, $totalCourses, 0, $alreadyScheduledCount, $retry)
            );
        }

        $pendingCourses = max(0, $totalCourses - $alreadyScheduledCount);

        $emitProgress = function($processed, $total) use ($onProgress) {
            if (is_callable($onProgress)) {
                $onProgress(array(
                    'type' => 'progress',
                    'total_process' => $processed,
                    'total_data' => $total,
                ));
            }
        };

        $emitProgress(0, $pendingCourses);

        $processed = 0;
        try {
            DB::transaction(function () use ($exam, $slotDetails, $campusRooms, $emitProgress, $pendingCourses, &$processed, $retry) {
            if (!$retry) {
                ExaminationDetails::where('examinations_id', '=', $exam->examinations_id)->delete();
                ExaminationCourse::where('examinations_id', '=', $exam->examinations_id)->update(['status' => 0, 'reason' => null]);
            }

            $excludedDays = DB::table('exam_slot_weekends')
                ->where('exam_time_slot_id', '=', $exam->exam_time_slot_id)
                ->pluck('weekend_id')
                ->map(function ($day) {
                    return (int) $day;
                })
                ->all();

            $slotDetailsByDay = $slotDetails->groupBy('day_id');
            $campusRoomsById = $campusRooms->keyBy('id');
            $campusRoomIds = $campusRoomsById->keys()->all();
            $periods = getDatesFromRange($exam->start_date->format('Y-m-d'), $exam->end_date->format('Y-m-d'));
            shuffle($periods);

            $coursesByPriority = ExaminationCourse::where('examinations_id', '=', $exam->examinations_id)
                ->where('status', '=', 0)
                ->get()
                ->groupBy(function ($course) {
                    $priority = (int) $course->priority;
                    return ($priority >= 1 && $priority <= 19) ? $priority : 999;
                });

            $priorities = array_merge(range(1, 19), [999]);

            foreach ($priorities as $priority) {
                $courses = $coursesByPriority->get($priority, collect())->shuffle();

                foreach ($courses as $course) {
                    $subject = $course->subject_id;
                    $preferDate = $course->prefer_date ? $course->prefer_date->format('Y-m-d') : null;
                    $preferTime = $course->prefer_start_time;
                    $candidateDates = $preferDate ? [$preferDate] : $periods;
                    $preferredRoomIds = array();
                    if ($course->prefer_room !== null && trim($course->prefer_room) !== '') {
                        foreach (explode(',', $course->prefer_room) as $roomId) {
                            $roomId = intval(trim($roomId));
                            if ($roomId > 0 && $campusRoomsById->has($roomId)) {
                                $preferredRoomIds[] = $roomId;
                            }
                        }
                    }
                    $courseRooms = count($preferredRoomIds) > 0
                        ? $campusRoomsById->only($preferredRoomIds)->values()
                        : $campusRoomsById->values();
                    $scheduled = false;

                    foreach ($candidateDates as $slotDate) {
                        $timestamp = strtotime($slotDate);
                        if ($timestamp === false) {
                            continue;
                        }

                        $dayId = (int) date('N', $timestamp);
                        if (in_array($dayId, $excludedDays, true)) {
                            continue;
                        }

                        $daySlots = $slotDetailsByDay->get($dayId, collect());
                        if ($daySlots->isEmpty()) {
                            continue;
                        }

                        if ($preferTime !== null && $preferTime !== '') {
                            $preferClock = substr(strlen($preferTime) === 5 ? $preferTime . ':00' : $preferTime, 0, 8);
                            $daySlots = $daySlots->filter(function ($slotDetail) use ($preferClock) {
                                $slotClock = substr(strlen($slotDetail->start_time) === 5 ? $slotDetail->start_time . ':00' : $slotDetail->start_time, 0, 8);
                                return $slotClock === $preferClock;
                            });
                        }

                        foreach ($daySlots->shuffle() as $slotDetail) {
                            $slotId = $slotDetail->id;

                            if (slotEmpty($slotDate, $dayId, $slotId)) {
                                continue;
                            }

                            if (checkStudentExamClash($slotDate, $dayId, $slotId, $subject)) {
                                continue;
                            }

                            $roomUsage = ExaminationDetails::whereIn('room_id', $campusRoomIds)
                                ->select('room_id', DB::raw('count(*) as total'))
                                ->groupBy('room_id')
                                ->pluck('total', 'room_id')
                                ->all();
                            $selectedRoom = null;
                            $selectedUsage = null;
                            foreach ($courseRooms as $candidateRoom) {
                                $usage = isset($roomUsage[$candidateRoom->id]) ? intval($roomUsage[$candidateRoom->id]) : 0;
                                if ($selectedRoom === null || $usage < $selectedUsage) {
                                    $selectedRoom = $candidateRoom->id;
                                    $selectedUsage = $usage;
                                }
                            }
                            if ($selectedRoom === null && count($campusRoomIds) > 0) {
                                $selectedRoom = $campusRoomIds[0];
                            }
                            if ($selectedRoom === null) {
                                continue;
                            }

                            $detail = new ExaminationDetails;
                            $detail->examinations_id = $exam->examinations_id;
                            $detail->examination_course_id = $course->examination_course_id;
                            $detail->slot_date = $slotDate;
                            $detail->day_id = $dayId;
                            $detail->slot_id = $slotId;
                            $detail->room_id = $selectedRoom;
                            $detail->subject_id = $subject;
                            $detail->subject_exam_papers_id = $course->subject_exam_papers_id;
                            $detail->created_by = Auth::user()->users_id;
                            $detail->updated_by = Auth::user()->users_id;
                            $detail->save();

                            $course->status = 1;
                            $course->reason = null;
                            $course->save();
                            $scheduled = true;
                            break 2;
                        }
                    }

                    if (!$scheduled) {
                        $course->status = 0;
                        $course->reason = 'No available exam slot';
                        $course->save();
                    }

                    $processed++;
                    $emitProgress($processed, $pendingCourses);
                }
            }
            });
        } catch (\Throwable $e) {
            return array(
                'success' => false,
                'remark' => 'Generation failed: '.$e->getMessage(),
                'errors' => array('Generation failed: '.$e->getMessage()),
                'summary' => $this->buildExamGenerateSummary($exam->examinations_id, $totalCourses, $processed, $alreadyScheduledCount, $retry),
            );
        }

        $scheduled = ExaminationCourse::where('examinations_id', '=', $exam->examinations_id)->where('status', 1)->count();
        $summary = $this->buildExamGenerateSummary($exam->examinations_id, $totalCourses, $processed, $alreadyScheduledCount, $retry);
        if ($scheduled == 0) {
            $remark = 'Generation failed: 0 of '.$totalCourses.' exam papers were scheduled. Check the exam date range, the exam time slot days, weekend exclusions and paper preferred dates.';
            return array(
                'success' => false,
                'remark' => $remark,
                'errors' => array($remark),
                'summary' => $summary,
            );
        }

        session(['successStatus' => 'Successfully generate timetable']);
        return array(
            'success' => true,
            'remark' => 'Successfully generate timetable',
            'summary' => $summary,
        );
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
        $tree = $this->getSpaceInfo($etc->prefer_room,$examination->campus_id);

        return view('examinationschedule.addspacemodal',compact('tree','etc'));
    }

    public function getSpaceInfo($selected,$campusID){
        $selectedIds = array_values(array_filter(array_map('trim', explode(',', (string) $selected)), function ($value) {
            return $value !== '';
        }));

        $campuses = Campus::where('id','=',$campusID)->get();
        $zoneIds = DB::table('zone_campuses')->where('campus_id','=',$campusID)->pluck('zone_id');
        $zones = Zone::whereIn('id',$zoneIds)->orderBy('code')->get();
        $buildings = Building::where('isActive','=','Y')->where('campus_id','=',$campusID)->whereIn('zone_id',$zoneIds)->orderBy('code')->get();
        $levels = Level::where('isActive','=','Y')->whereIn('building_id',$buildings->pluck('id'))->orderBy('code')->get();
        $rooms = Room::where('room.isActive','=','Y')
            ->whereIn('room.building_id',$buildings->pluck('id'))
            ->whereIn('room.level_id',$levels->pluck('id'))
            ->orderBy('room.code')
            ->get(['room.id','room.code','room.name','room.level_id','room.building_id']);

        $tree = '<ul id="tree1">';

        foreach ($campuses as $campus){
            $tree .= '<li><a href="#">'.e($campus->code.'-'.$campus->name).'</a>';
            if ($zones->isNotEmpty()){
                $tree .= '<ul>';
                foreach ($zones as $zone) {
                    if (!$buildings->where('zone_id',$zone->id)->count()) {
                        continue;
                    }
                    $tree .= '<li><a href="#">'.e($zone->code.'-'.$zone->name).'</a>';
                    $tree .= '<ul>';
                    foreach ($buildings as $building) {
                        if ($building->zone_id!=$zone->id) {
                            continue;
                        }
                        $buildingLevels = $levels->where('building_id',$building->id);
                        $tree .= '<li><a href="#">'.e($building->code.'-'.$building->name).'</a>';
                        if ($buildingLevels->isNotEmpty()){
                            $tree .= '<ul>';
                            foreach ($buildingLevels as $level) {
                                $tree .= '<li><a href="#">'.e($level->code.'-'.$level->name).'</a>';
                                $levelRooms = $rooms->where('level_id',$level->id);
                                if ($levelRooms->isNotEmpty()){
                                    $tree .= '<ul>';
                                    foreach ($levelRooms as $room) {
                                        $chk = in_array((string) $room->id,$selectedIds,true) ? 'checked' : '';
                                        $tree .= '<li><input name="lstRoom" type="checkbox" style="margin-right: 10px; cursor: pointer;" value="'.e($room->id).'" '.$chk.' />'.e($room->code.'-'.$room->name).'</li>';
                                    }
                                    $tree .= '</ul>';
                                }
                                $tree .= '</li>';
                            }
                            $tree .= '</ul>';
                        }
                        $tree .= '</li>';
                    }
                    $tree .= '</ul>';
                    $tree .= '</li>';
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
