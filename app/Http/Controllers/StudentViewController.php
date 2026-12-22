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
use App\Support\StudentTimetablePdf;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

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
		return view('studentview.viewStudentTimetable', compact('faculties', 'campuses', 'subjects', 'academicsessions'));
	}

	private function studentTimetableQuery(): Builder
	{
		$slotRanges = DB::table('timetable_details')
			->selectRaw('day_id, room_id, subject_id, group_id, MIN(slot_id) as min_slot, MAX(slot_id) as max_slot')
			->groupBy('day_id', 'room_id', 'subject_id', 'group_id');

		return DB::table('timetable_details as a')
		->join('calendar_day','calendar_day.id','a.day_id')
		->join('room','room.id','a.room_id')
		->join('subject','subject.id','a.subject_id')
		->join('classes','classes.id','a.group_id')
		->join('timetables','timetables.timetables_id','a.timetables_id')
		->join('academic_session','academic_session.id','timetables.academicsession_id')
		->join('users','users.users_id','a.lecturer_id')
		->leftJoinSub($slotRanges, 'slot_range', function ($join) {
			$join->on('slot_range.day_id','=','a.day_id')
				->on('slot_range.room_id','=','a.room_id')
				->on('slot_range.subject_id','=','a.subject_id')
				->on('slot_range.group_id','=','a.group_id');
		})
		->leftJoin('slots as start_slot','start_slot.id','=','slot_range.min_slot')
		->leftJoin('slots as end_slot','end_slot.id','=','slot_range.max_slot')
		->select('a.subject_id','a.day_id','academic_session.academic_session_name','calendar_day.name as day','room.name','subject.subject_name','subject.subject_code','classes.classes_name', 'users.name as lecturer',
		'start_slot.start_time as start_time',
		'end_slot.end_time as end_time',
		DB::raw("(SELECT group_concat(distinct group_name) FROM `group` t WHERE t.id IN (SELECT group_id FROM class_student_groups WHERE class_id=classes.id)) AS groups_name"))
		->where('academic_session.isActive','Y')
		->where('timetables.publish_status','Y')
		->where('timetables.isdisplay','Y');
	}

	private function studentTimetableListing(Request $request, string $prefix = ''): Builder
	{
		$campus = $request->input($prefix.'campus');
		$faculty = $request->input($prefix.'faculty');
		$academicsession = $request->input($prefix.'academicsession');
		$course = $request->input($prefix.'course');

		$query = $this->studentTimetableQuery()
		->when($campus, function (Builder $query) use ($campus) {
			return $query->where('timetables.campus_id', $campus);
		})
		->when($faculty, function (Builder $query) use ($faculty) {
			return $query->where('timetables.faculty_id', $faculty);
		})
		->when($academicsession, function (Builder $query) use ($academicsession) {
			return $query->where('timetables.academicsession_id', $academicsession);
		})
		->when($course, function (Builder $query) use ($course) {
			$like = '%'.$course.'%';

			return $query->where(function (Builder $query) use ($like) {
				$query->where('subject.subject_name', 'LIKE', $like)
					->orWhere('subject.subject_code', 'LIKE', $like);
			});
		})
		->distinct();

		if (empty($campus) && empty($faculty) && empty($course)) {
			$query->where('a.timetables_id', '');
		}

		return $query;
	}

	public function listTimetable(Request $request){
		ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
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

		$tds = $this->studentTimetableListing($request);

		$total = DB::selectOne('select count(*) as aggregate from ('.$tds->toSql().') as count_query', $tds->getBindings())->aggregate;
		$data = $tds->offset($this->datatableStart($request))->limit($this->datatableLength($request))->orderby('academic_session.academic_session_name','ASC')->orderby('a.subject_id','ASC')->orderby('a.day_id','ASC')->get();
		
		return response()->json([
			'data' => $data ,
			'campus_name' => $campus_name,
			'faculty_name' => $faculty_name,
			'campus_code' => $campus_code,
			'faculty_code' => $faculty_code,
			'recordsTotal' =>  $total,
			'recordsFiltered' => $total ,
			'draw' => $request->draw
		]);
	}

	public function viewlistExcel(Request $request){
		ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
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

		$tds = $this->studentTimetableListing($request, 'excel');

		$datas = $tds->orderby('academic_session.academic_session_name','ASC')->orderby('a.subject_id','ASC')->orderby('a.day_id','ASC')->get();
		return view('studentview.viewListExcel', compact('datas','campus_name','faculty_name','campus_code','faculty_code'));
		
	}

	public function viewlistPDF(Request $request){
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

		$tds = $this->studentTimetableListing($request, 'pdf');

		$datas = $tds->orderby('academic_session.academic_session_name','ASC')->orderby('a.subject_id','ASC')->orderby('a.day_id','ASC')->get();

		$pdf = (new StudentTimetablePdf())->generate($datas, $campus_name, $campus_code, $faculty_name, $faculty_code);

		return response($pdf, 200, [
			'Content-Type' => 'application/pdf',
			'Content-Disposition' => 'attachment; filename="Timetable.pdf"',
		]);
	}

	public function info()
	{
		return view('studentview.viewTimetableInfo');
	}

}
