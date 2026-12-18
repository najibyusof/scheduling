<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Model\LecturerTrack;
use App\Model\LecturerTrackBlockSlot;
use App\Model\LecturerTrackPresetting;
use App\Model\Zone;
use App\User;
use App\Models;
use Carbon\Carbon;
use Auth;
use App\Model\UserRole;

class LecturerTrackController extends Controller
{
    public function index()
    {
        $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', Auth::user()->campussession->id)->where('role_id',Auth::user()->rolesession->id)->first();
        if($userrole->department_id){
            $faculties = Zone::select('id', 'code', 'name')->where('id', $userrole->department_id)->where('isActive', 'Y')->orderBy('code')->get();
        }else{
            $faculties = Zone::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
        }
        $lecturertracks = LecturerTrack::all();
        $grades = User::select('grade')->groupBy('grade')->pluck('grade');
        $model = Models::where('sub_components','lecturertrack')->first();
        return view('lecturertrack.viewLecturerTrack',compact('faculties','grades','lecturertracks','model', 'userrole'));
    }

    public function listLecturerTrack(Request $request){
        $searchValue = $_POST['search']['value'];
        $columnIndex = $_POST['order'][0]['column'];
        $columnName = $_POST['columns'][$columnIndex]['data'];
        $columnSortOrder = $_POST['order'][0]['dir'];

        // $db = LecturerTrack::with('faculty');

        // Datatables Search
        $db = LecturerTrack::when($searchValue, function($query) use ($searchValue){
            // return $query->WhereHas('faculty', function ($que) use ($searchValue) {
            //     return $que->where('name', 'LIKE', "%" . $searchValue . "%")->orWhere('code', 'LIKE', "%" . $searchValue . "%");
            // })
            return $query->where('lecturer_track_code', 'LIKE', "%" . $searchValue . "%")
            ->orWhere('lecturer_track_name', 'LIKE', "%" . $searchValue . "%")
            ->orWhere('lecturer_track_grade', 'LIKE', "%" . $searchValue . "%");
        });

        // Manual Search
        $db->when($request->code, function ($query) use ($request) {
            return $query->where('lecturer_track_code','LIKE', '%'.$request->code.'%');
        })->when($request->name, function ($query) use ($request) {
            return $query->where('lecturer_track_name','LIKE', '%'.$request->name.'%');
        })->when($request->grade, function ($query) use ($request) {
            return $query->where('lecturer_track_grade','LIKE', '%'.$request->grade.'%');
        });

        // Ordering
        $columns = array(
            0 =>'code',
            1 =>'lecturer_track_code',
            2 =>'lecturer_track_name',
            3 =>'lecturer_track_grade',
        );
        $columnsIndex = $request->input('order.0.column');
        $column = $columns[$columnsIndex];
        // $db->when($columnsIndex == 0 || $columnsIndex == 1 || $columnsIndex == 2 || $columnsIndex == 3, function ($query) use ($column,$columnSortOrder) {
            // return $query->orderBy($column,$columnSortOrder);
        // });


        $total = $db->count();
        $data = $db->offset($request->start)->limit($request->length)->get();

        return response()->json([
            'data' => $data ,
            'recordsTotal' =>  $total,
            'recordsFiltered' => $total ,
            'draw' => $request->draw
        ]);
    }

    public function create()
    {
        $facultys = Zone::select('id','code','name')->where('isActive','=','Y')->orderBy('code')->get();
        $grades = User::select('grade')->groupBy('grade')->pluck('grade');
        $lecturertrackpresettings = LecturerTrackPresetting::all();
        $model = 'lecturertrack';
        return view('lecturertrack.createLecturerTrack', compact('facultys','grades','lecturertrackpresettings','model'));
    }

    public function store(Request $request)
    {
        $validationRule = [
            // 'faculty' => 'required',
            'grade' => 'required',
            'lecturertrack' => 'required',
            'hourperday' => 'required',
            'hourperweek' => 'required',
        ];

        $validationMessage = [
            // 'faculty.required' => 'Field faculty is required',
            'grade.required' => 'Field grade required',
            'lecturertrack.required' => 'Field code required',
            'hourperday.required' => 'Field hour per day required',
            'hourperweek.required' => 'Field hour per week required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        // $duplicateChecker = LecturerTrack::where("lecturer_track_faculty_id", $request->faculty)
        $duplicateChecker = LecturerTrack::where("lecturer_track_grade", $request->grade)
        ->where("lecturer_track_presetting_id", $request->lecturertrack)
        ->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Lecturer track already existed.'],
            ), 422);
        }
        else{
            $track = new LecturerTrack;
            // $track->lecturer_track_faculty_id = $request->faculty;
            $track->lecturer_track_grade = $request->grade;
            $track->lecturer_track_presetting_id = $request->lecturertrack;
            $trackpresetting = LecturerTrackPresetting::where('id', $request->lecturertrack)->first();
            $track->lecturer_track_code = $trackpresetting->lecturer_track_presetting_code;
            $track->lecturer_track_name = $trackpresetting->lecturer_track_presetting_name;
            $track->hour_per_day = $request->hourperday;
            $track->hour_per_week = $request->hourperweek;
            $track->save();


            if ($request->mondayStart || $request->mondayEnd || $request->chkMonday){
                $blockslot = new LecturerTrackBlockSlot;
                $blockslot->lecturer_track_id = $track->id;
                $blockslot->day_id = 1;
                $blockslot->start_time = $request->mondayStart!='-'? $request->mondayStart: null;
                $blockslot->end_time = $request->mondayEnd!='-'? $request->mondayEnd: null;
                $blockslot->allday = $request->chkMonday? 'Y':'N';
                $blockslot->save();
            }

            if ($request->tuesdayStart || $request->tuesdayEnd || $request->chkTuesday){
                $blockslot = new LecturerTrackBlockSlot;
                $blockslot->lecturer_track_id = $track->id;
                $blockslot->day_id = 2;
                $blockslot->start_time = $request->tuesdayStart!='-'? $request->tuesdayStart: null;
                $blockslot->end_time = $request->tuesdayEnd!='-'? $request->tuesdayEnd: null;
                $blockslot->allday = $request->chkTuesday? 'Y':'N';
                $blockslot->save();
            }

            if ($request->wednesdayStart || $request->wednesdayEnd || $request->chkWednesday){
                $blockslot = new LecturerTrackBlockSlot;
                $blockslot->lecturer_track_id = $track->id;
                $blockslot->day_id = 3;
                $blockslot->start_time = $request->wednesdayStart!='-'? $request->wednesdayStart: null;
                $blockslot->end_time = $request->wednesdayEnd!='-'? $request->wednesdayEnd: null;
                $blockslot->allday = $request->chkWednesday? 'Y':'N';
                $blockslot->save();
            }

            if ($request->thursdayStart || $request->thursdayEnd || $request->chkThursday){
                $blockslot = new LecturerTrackBlockSlot;
                $blockslot->lecturer_track_id = $track->id;
                $blockslot->day_id = 4;
                $blockslot->start_time = $request->thursdayStart!='-'? $request->thursdayStart: null;
                $blockslot->end_time = $request->thursdayEnd!='-'? $request->thursdayEnd: null;
                $blockslot->allday = $request->chkThursday? 'Y':'N';
                $blockslot->save();
            }

            if ($request->fridayStart || $request->fridayEnd || $request->chkFriday){
                $blockslot = new LecturerTrackBlockSlot;
                $blockslot->lecturer_track_id = $track->id;
                $blockslot->day_id = 5;
                $blockslot->start_time = $request->fridayStart!='-'? $request->fridayStart: null;
                $blockslot->end_time = $request->fridayEnd!='-'? $request->fridayEnd: null;
                $blockslot->allday = $request->chkFriday? 'Y':'N';
                $blockslot->save();
            }

            if ($request->saturdayStart || $request->saturdayEnd || $request->chkSaturday){
                $blockslot = new LecturerTrackBlockSlot;
                $blockslot->lecturer_track_id = $track->id;
                $blockslot->day_id = 6;
                $blockslot->start_time = $request->saturdayStart!='-'? $request->saturdayStart: null;
                $blockslot->end_time = $request->saturdayEnd!='-'? $request->saturdayEnd: null;
                $blockslot->allday = $request->chkSaturday? 'Y':'N';
                $blockslot->save();
            }

            if ($request->sundayStart || $request->sundayEnd || $request->chkSunday){
                $blockslot = new LecturerTrackBlockSlot;
                $blockslot->lecturer_track_id = $track->id;
                $blockslot->day_id = 7;
                $blockslot->start_time = $request->sundayStart!='-'? $request->sundayStart: null;
                $blockslot->end_time = $request->sundayEnd!='-'? $request->sundayEnd: null;
                $blockslot->allday = $request->chkSunday? 'Y':'N';
                $blockslot->save();
            }
        }

        auditTrail('Create','Pre-settings','Lecturer Track',$track->id,$track->lecturer_track_name.' ('.$track->lecturer_track_code.')',Auth::user()->users_id);
        session(['successStatus' => 'Successfully create lecturer track']);
        return response()->json(array('success' => true));
    }

    public function edit($id)
    {
        $lecturertrack = LecturerTrack::find(decrypt($id));
        $facultys = Zone::select('id','code','name')->where('isActive','=','Y')->orderBy('code')->get();
        $grades = User::select('grade')->groupBy('grade')->pluck('grade');
        $blockslots = LecturerTrackBlockSlot::where('lecturer_track_id',decrypt($id))->get();
        // dd($blockslots);
        $lecturertrackpresettings = LecturerTrackPresetting::all();
        $model = 'lecturertrack';
        return view('lecturertrack.editLecturerTrack', compact('lecturertrack','facultys','blockslots','grades','lecturertrackpresettings','model'));
    }

    public function update(Request $request, $id)
    {
        $validationRule = [
            // 'faculty' => 'required',
            // 'grade' => 'required',
            // 'lecturertrack' => 'required',
            'hourperday' => 'required',
            'hourperweek' => 'required',
        ];

        $validationMessage = [
            // 'faculty.required' => 'Field faculty is required',
            // 'grade.required' => 'Field grade required',
            // 'lecturertrack.required' => 'Field code required',
            'hourperday.required' => 'Field hour per day required',
            'hourperweek.required' => 'Field hour per week required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $track = LecturerTrack::find(decrypt($id));
        // $track->lecturer_track_faculty_id = $request->faculty;
        // $track->lecturer_track_grade = $request->grade;
        // $track->lecturer_track_presetting_id = $request->lecturertrack;
        // $trackpresetting = LecturerTrackPresetting::where('id', $request->lecturertrack)->first();
        // $track->lecturer_track_code = $trackpresetting->lecturer_track_presetting_code;
        // $track->lecturer_track_name = $trackpresetting->lecturer_track_presetting_name;
        $track->hour_per_day = $request->hourperday;
        $track->hour_per_week = $request->hourperweek;
        $track->save();


        if ($request->mondayStart || $request->mondayEnd || $request->chkMonday){
            $blockslot = LecturerTrackBlockSlot::where('lecturer_track_id',$track->id)->where('day_id',1)->first();
            $blockslot->day_id = 1;
            $blockslot->start_time = $request->mondayStart!='-'? $request->mondayStart: null;
            $blockslot->end_time = $request->mondayEnd!='-'? $request->mondayEnd: null;
            $blockslot->allday = $request->chkMonday? 'Y':'N';
            $blockslot->save();
        }

        if ($request->tuesdayStart || $request->tuesdayEnd || $request->chkTuesday){
            $blockslot = LecturerTrackBlockSlot::where('lecturer_track_id',$track->id)->where('day_id',2)->first();
            $blockslot->day_id = 2;
            $blockslot->start_time = $request->tuesdayStart!='-'? $request->tuesdayStart: null;
            $blockslot->end_time = $request->tuesdayEnd!='-'? $request->tuesdayEnd: null;
            $blockslot->allday = $request->chkTuesday? 'Y':'N';
            $blockslot->save();
        }

        if ($request->wednesdayStart || $request->wednesdayEnd || $request->chkWednesday){
            $blockslot = LecturerTrackBlockSlot::where('lecturer_track_id',$track->id)->where('day_id',3)->first();
            $blockslot->day_id = 3;
            $blockslot->start_time = $request->wednesdayStart!='-'? $request->wednesdayStart: null;
            $blockslot->end_time = $request->wednesdayEnd!='-'? $request->wednesdayEnd: null;
            $blockslot->allday = $request->chkWednesday? 'Y':'N';
            $blockslot->save();
        }

        if ($request->thursdayStart || $request->thursdayEnd || $request->chkThursday){
            $blockslot = LecturerTrackBlockSlot::where('lecturer_track_id',$track->id)->where('day_id',4)->first();
            $blockslot->day_id = 4;
            $blockslot->start_time = $request->thursdayStart!='-'? $request->thursdayStart: null;
            $blockslot->end_time = $request->thursdayEnd!='-'? $request->thursdayEnd: null;
            $blockslot->allday = $request->chkThursday? 'Y':'N';
            $blockslot->save();
        }

        if ($request->fridayStart || $request->fridayEnd || $request->chkFriday){
            $blockslot = new LecturerTrackBlockSlot;
            $blockslot->lecturer_track_id = $track->id;
            $blockslot->day_id = 5;
            $blockslot->start_time = $request->fridayStart!='-'? $request->fridayStart: null;
            $blockslot->end_time = $request->fridayEnd!='-'? $request->fridayEnd: null;
            $blockslot->allday = $request->chkFriday? 'Y':'N';
            $blockslot->save();
        }

        if ($request->saturdayStart || $request->saturdayEnd || $request->chkSaturday){
            $blockslot = new LecturerTrackBlockSlot;
            $blockslot->lecturer_track_id = $track->id;
            $blockslot->day_id = 6;
            $blockslot->start_time = $request->saturdayStart!='-'? $request->saturdayStart: null;
            $blockslot->end_time = $request->saturdayEnd!='-'? $request->saturdayEnd: null;
            $blockslot->allday = $request->chkSaturday? 'Y':'N';
            $blockslot->save();
        }

        if ($request->sundayStart || $request->sundayEnd || $request->chkSunday){
            $blockslot = new LecturerTrackBlockSlot;
            $blockslot->lecturer_track_id = $track->id;
            $blockslot->day_id = 7;
            $blockslot->start_time = $request->sundayStart!='-'? $request->sundayStart: null;
            $blockslot->end_time = $request->sundayEnd!='-'? $request->sundayEnd: null;
            $blockslot->allday = $request->chkSunday? 'Y':'N';
            $blockslot->save();
        }

        auditTrail('Edit','Pre-settings','Lecturer Track',$track->id,$track->lecturer_track_name.' ('.$track->lecturer_track_code.')',Auth::user()->users_id);
        session(['successStatus' => 'Successfully update lecturer track']);
        return response()->json(array('success' => true));
    }

    public function destroy(Request $request)
    {
        $blockslots = LecturerTrackBlockSlot::where('lecturer_track_id',decrypt($request->id));
        $blockslots->delete();
        $lecturertrack = LecturerTrack::find(decrypt($request->id));
        auditTrail('Delete','Pre-settings','Lecturer Track',$lecturertrack->id,$lecturertrack->lecturer_track_name.' ('.$lecturertrack->lecturer_track_code.')',Auth::user()->users_id);
        $lecturertrack->delete();
        session(['successStatus' => 'Successfully remove lecturer track']);
        return response()->json(array('success' => true));
    }
}
