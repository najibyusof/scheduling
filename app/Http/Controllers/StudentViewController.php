<?php

namespace App\Http\Controllers;

use App\Model\AcademicSession;
use Illuminate\Http\Request;
use App\Model\Zone;
use App\Model\Campus;
use App\Model\Subject;
use App\Model\Timetable;
use App\Model\TimetableCourse;
use App\Model\TimetableDetail;
use Illuminate\Support\Facades\DB;
use PDF;

class StudentViewController extends Controller
{

	public function index()
	{
		return view('studentview.viewEnterStudent');
	}

	public function view()
	{
		$faculties = Zone::select('id', 'code', 'name')->orderBy('code', 'asc')->get();
		$campuses = Campus::select('id', 'code', 'name')->orderBy('code', 'asc')->get();
		$subjects = Subject::select('id', 'subject_code', 'subject_name')->orderBy('subject_code', 'asc')->get();
		$academicsessions = AcademicSession::select('id','academic_session_name')->orderby('academic_session_name','ASC')->get();
		return view('studentview.viewStudentTimetable', compact('faculties', 'campuses', 'subjects', 'timetables','academicsessions'));
	}

	public function listTimetable(Request $request){
		ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
		DB::enableQueryLog();
		$campus_name = '-';
		$campus_code = '-';
		$faculty_name = '-';
		$faculty_code = '-';
		if ($request->campus!=null){
			$campus = Campus::find($request->campus);
			$campus_name = $campus->name;
			$campus_code = $campus->code;
		}

		if ($request->faculty!=null){
			$faculty = Zone::find($request->faculty);
			$faculty_name = $faculty->name;
			$faculty_code = $faculty->code;
		}

		$tds = DB::table('timetable_details as a')
		->join('calendar_day','calendar_day.id','a.day_id')
		->join('room','room.id','a.room_id')
		->join('subject','subject.id','a.subject_id')
		->join('classes','classes.id','a.group_id')
		->join('timetables','timetables.timetables_id','a.timetables_id')
		->join('academic_session','academic_session.id','timetables.academicsession_id')
		->join('users','users.users_id','a.lecturer_id')
		->select('a.subject_id','a.day_id','academic_session.academic_session_name','calendar_day.name as day','room.name','subject.subject_name','subject.subject_code','classes.classes_name', 'users.name as lecturer', 
		DB::raw("(select d.start_time from slots d where d.id in (select min(b.slot_id) from timetable_details b where b.day_id=a.day_id and b.room_id=a.room_id and b.subject_id=a.subject_id and b.group_id=a.group_id)) as start_time"), 
		DB::raw("(select e.end_time from slots e where e.id in (select max(c.slot_id) from timetable_details c where c.day_id=a.day_id and c.room_id=a.room_id and c.subject_id=a.subject_id and c.group_id=a.group_id)) as end_time"),
		DB::raw("(SELECT group_concat(distinct group_name) FROM `group` t WHERE t.id IN (SELECT group_id FROM class_student_groups WHERE class_id=classes.id)) AS groups_name"))
		->when($request->campus, function($query) use ($request){
			return $query->where('timetables.campus_id',$request->campus);
		})
		->when($request->faculty, function($query) use ($request){
			return $query->where('timetables.faculty_id',$request->faculty);
		})
		->when($request->academicsession, function($query) use ($request){
			return $query->where('timetables.academicsession_id',$request->academicsession);
		})
		->when($request->course, function ($query) use ($request) {
			return $query->where('subject.subject_name', 'LIKE', '%'.$request->course.'%')->orwhere('subject.subject_code', 'LIKE', '%'.$request->course.'%');
		})
		->where('academic_session.isActive','Y')
		->where('timetables.publish_status','Y')
		->where('timetables.isdisplay','Y')
		->where('academic_session.isActive','Y')
		->distinct();

		if (empty($request->campus) && empty($request->faculty) && empty($request->course)){
			$tds = $tds->where('a.timetables_id',"");
		}

		$total = sizeof($tds->get());
		$data = $tds->offset($request->start)->limit($request->length)->orderby('academic_session.academic_session_name','ASC')->orderby('a.subject_id','ASC')->orderby('a.day_id','ASC')->get();
		
		return response()->json([
			'data' => $data ,
			'campus_name' => $campus_name,
			'faculty_name' => $faculty_name,
			'campus_code' => $campus_code,
			'faculty_code' => $faculty_code,
			'recordsTotal' =>  $total,
			'recordsFiltered' => $total ,
			'draw' => $request->draw,
			'query' => DB::getQueryLog()
		]);
	}

	public function viewlistExcel(Request $request){
		ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
		DB::enableQueryLog();
		$campus_name = '';
		$campus_code = '';
		$faculty_name = '';
		$faculty_code = '';
		if ($request->excelcampus!=null){
			$campus = Campus::find($request->excelcampus);
			$campus_name = $campus->name;
			$campus_code = $campus->code;
		}

		if ($request->excelfaculty!=null){
			$faculty = Zone::find($request->excelfaculty);
			$faculty_name = $faculty->name;
			$faculty_code = $faculty->code;
		}

		$tds = DB::table('timetable_details as a')
		->join('calendar_day','calendar_day.id','a.day_id')
		->join('room','room.id','a.room_id')
		->join('subject','subject.id','a.subject_id')
		->join('classes','classes.id','a.group_id')
		->join('timetables','timetables.timetables_id','a.timetables_id')
		->join('academic_session','academic_session.id','timetables.academicsession_id')
		->join('users','users.users_id','a.lecturer_id')
		->select('a.subject_id','a.day_id','academic_session.academic_session_name','calendar_day.name as day','room.name','subject.subject_name','subject.subject_code','classes.classes_name', 'users.name as lecturer', 
		DB::raw("(select d.start_time from slots d where d.id in (select min(b.slot_id) from timetable_details b where b.day_id=a.day_id and b.room_id=a.room_id and b.subject_id=a.subject_id and b.group_id=a.group_id)) as start_time"), 
		DB::raw("(select e.end_time from slots e where e.id in (select max(c.slot_id) from timetable_details c where c.day_id=a.day_id and c.room_id=a.room_id and c.subject_id=a.subject_id and c.group_id=a.group_id)) as end_time"),
		DB::raw("(SELECT group_concat(distinct group_name) FROM `group` t WHERE t.id IN (SELECT group_id FROM class_student_groups WHERE class_id=classes.id)) AS groups_name"))
		->when($request->excelcampus, function($query) use ($request){
			return $query->where('timetables.campus_id',$request->excelcampus);
		})
		->when($request->excelfaculty, function($query) use ($request){
			return $query->where('timetables.faculty_id',$request->excelfaculty);
		})
		->when($request->excelacademicsession, function($query) use ($request){
			return $query->where('timetables.academicsession_id',$request->excelacademicsession);
		})
		->when($request->excelcourse, function ($query) use ($request) {
			return $query->where('subject.subject_name', 'LIKE', '%'.$request->excelcourse.'%')->orwhere('subject.subject_code', 'LIKE', '%'.$request->excelcourse.'%');
		})
		->where('academic_session.isActive','Y')
		->where('timetables.publish_status','Y')
		->where('timetables.isdisplay','Y')
		->where('academic_session.isActive','Y')
		->distinct();

		if (empty($request->excelcampus) && empty($request->excelfaculty) && empty($request->excelcourse)){
			$tds = $tds->where('a.timetables_id',"");
		}

		$total = sizeof($tds->get());
		$datas = $tds->orderby('academic_session.academic_session_name','ASC')->orderby('a.subject_id','ASC')->orderby('a.day_id','ASC')->get();
		return view('studentview.viewListExcel', compact('datas','campus_name','faculty_name','campus_code','faculty_code'));
		
	}

	public function viewlistPDF(Request $request){
		ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
		DB::enableQueryLog();
		$campus_name = '';
		$campus_code = '';
		$faculty_name = '';
		$faculty_code = '';
		if ($request->pdfcampus!=null){
			$campus = Campus::find($request->pdfcampus);
			$campus_name = $campus->name;
			$campus_code = $campus->code;
		}

		if ($request->pdffaculty!=null){
			$faculty = Zone::find($request->pdffaculty);
			$faculty_name = $faculty->name;
			$faculty_code = $faculty->code;
		}

		$tds = DB::table('timetable_details as a')
		->join('calendar_day','calendar_day.id','a.day_id')
		->join('room','room.id','a.room_id')
		->join('subject','subject.id','a.subject_id')
		->join('classes','classes.id','a.group_id')
		->join('timetables','timetables.timetables_id','a.timetables_id')
		->join('academic_session','academic_session.id','timetables.academicsession_id')
		->join('users','users.users_id','a.lecturer_id')
		->select('a.subject_id','a.day_id','academic_session.academic_session_name','calendar_day.name as day','room.name','subject.subject_name','subject.subject_code','classes.classes_name', 'users.name as lecturer', 
		DB::raw("(select d.start_time from slots d where d.id in (select min(b.slot_id) from timetable_details b where b.day_id=a.day_id and b.room_id=a.room_id and b.subject_id=a.subject_id and b.group_id=a.group_id)) as start_time"), 
		DB::raw("(select e.end_time from slots e where e.id in (select max(c.slot_id) from timetable_details c where c.day_id=a.day_id and c.room_id=a.room_id and c.subject_id=a.subject_id and c.group_id=a.group_id)) as end_time"),
		DB::raw("(SELECT group_concat(distinct group_name) FROM `group` t WHERE t.id IN (SELECT group_id FROM class_student_groups WHERE class_id=classes.id)) AS groups_name"))
		->when($request->pdfcampus, function($query) use ($request){
			return $query->where('timetables.campus_id',$request->pdfcampus);
		})
		->when($request->pdffaculty, function($query) use ($request){
			return $query->where('timetables.faculty_id',$request->pdffaculty);
		})
		->when($request->pdfacademicsession, function($query) use ($request){
			return $query->where('timetables.academicsession_id',$request->pdfacademicsession);
		})
		->when($request->pdfcourse, function ($query) use ($request) {
			return $query->where('subject.subject_name', 'LIKE', '%'.$request->pdfcourse.'%')->orwhere('subject.subject_code', 'LIKE', '%'.$request->pdfcourse.'%');
		})
		->where('academic_session.isActive','Y')
		->where('timetables.publish_status','Y')
		->where('timetables.isdisplay','Y')
		->where('academic_session.isActive','Y')
		->distinct();

		if (empty($request->pdfcampus) && empty($request->pdffaculty) && empty($request->pdfcourse)){
			$tds = $tds->where('a.timetables_id',"");
		}

		$total = sizeof($tds->get());
		$datas = $tds->orderby('academic_session.academic_session_name','ASC')->orderby('a.subject_id','ASC')->orderby('a.day_id','ASC')->get();
		
		$pdf =  PDF::loadView('studentview.viewListPDF', compact('datas','campus_name','faculty_name','campus_code','faculty_code'));
		$pdf->setPaper('A4', 'landscape');
        return $pdf->download('Timetable'.'.pdf');
	}

	public function info()
	{
		return view('studentview.viewTimetableInfo');
	}

}
