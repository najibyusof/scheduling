<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\AcademicSession;
use App\Model\LecturerWeek;
use App\Model\AcademicSessionGroup;
use App\Models;
use Carbon\Carbon;
use Auth;
use Validator;
use Illuminate\Database\QueryException;

class AcademicSessionController extends Controller
{
    public function view(Request $request)
    {
        $academicsessions = AcademicSession::all();
        $groups = AcademicSessionGroup::all();
        $model = Models::where('sub_components','academicsession')->first();
        if ($request->isMethod('POST')) {
            $academicsessions = AcademicSession::when($request->code, function($query) use ($request) {
                return $query->where('academic_session_code','LIKE','%'.$request->code.'%');
            })->when($request->name, function($query) use ($request) {
                return $query->where('academic_session_name','LIKE','%'.$request->name.'%');
            })->when($request->description, function($query) use ($request) {
                return $query->where('academic_session_description','LIKE','%'.$request->description.'%');
            })->when($request->group, function($query) use ($request) {
                return $query->where('academic_session_group_id',$request->group);
            })->when($request->status, function($query) use ($request) {
                return $query->where('isActive',$request->status);
            })->get();

            $formData['code']=$request->code;
            $formData['name']=$request->name;
            $formData['description']=$request->description;
            $formData['group']=$request->group;
            $formData['status']=$request->status;
        	return view('academicsession.viewAcademicSession',compact('academicsessions','groups','model','formData'));
        }
    	return view('academicsession.viewAcademicSession',compact('academicsessions','groups','model'));
    }

    public function create()
    {
    	$academicsessions = AcademicSession::all();
        $groups = AcademicSessionGroup::select('id','academic_session_group_name','academic_session_group_desc')->where('isActive','=','Y')->get();
        $model = 'academicsession';
    	return view('academicsession.createAcademicSession',compact('academicsessions','groups','model'));
    }

    private function dateRangeError($request)
    {
        $start = $request->filled('start_date') ? Carbon::createFromFormat('d/m/Y', $request->start_date)->startOfDay() : null;
        $end = $request->filled('end_date') ? Carbon::createFromFormat('d/m/Y', $request->end_date)->startOfDay() : null;
        if ($start && $end && $end->lt($start)) {
            return 'End date cannot be less than start date.';
        }
        for ($i = 1; $i <= 14; $i++) {
            $weekStartValue = isset($request->start_date_week[$i]) ? $request->start_date_week[$i] : null;
            $weekEndValue = isset($request->end_date_week[$i]) ? $request->end_date_week[$i] : null;
            $weekStart = $weekStartValue ? Carbon::createFromFormat('d/m/Y', $weekStartValue)->startOfDay() : null;
            $weekEnd = $weekEndValue ? Carbon::createFromFormat('d/m/Y', $weekEndValue)->startOfDay() : null;
            if ($weekStart && $weekEnd && $weekEnd->lt($weekStart)) {
                return 'End date cannot be less than start date for Week '.$i.'.';
            }
        }
        return null;
    }

    public function store(Request $request)
    {
    	$validator = Validator::make($request->all(), [
            'code' => 'required',
            'name' => 'required',
            'description' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ]);

        if($validator->fails())
        {
            if($request->ajax())
            {
                return response()->json(array(
                    'success' => false,
                    'message' => 'There are incorect values in the form!',
                    'errors' => $validator->getMessageBag()->toArray()
                ), 422);
            }

            $this->throwValidationException(
                $request, $validator
            );

        }
        else {
            $dateRangeError = $this->dateRangeError($request);
            if ($dateRangeError) {
                return response()->json(array(
                    'success' => false,
                    'message' => 'Error',
                    'errors' => [$dateRangeError],
                ), 422);
            }

            try {

                $duplicateChecker = AcademicSession::where("academic_session_code", $request->code)
                ->where("academic_session_name", "LIKE", "%".$request->name."%")
                ->where("academic_session_group_id", $request->group)
                ->get();

                if(!$duplicateChecker->isEmpty()){
                    return response()->json(array(
                        'success' => false,
                        'message' => 'Error',
                        'errors' => ['Academic session already existed.'],
                    ), 422);
                }
                else{
                    $academicsession = new AcademicSession;
                    $academicsession->academic_session_code = $request->code;
                    $academicsession->academic_session_name = $request->name;
                    $academicsession->academic_session_description = $request->description;
                    $academicsession->academic_session_group_id = $request->group;
                    $academicsession->start_date = ($request->start_date)?Carbon::createFromFormat('d/m/Y', $request->start_date):null;
                    $academicsession->end_date = ($request->end_date)?Carbon::createFromFormat('d/m/Y', $request->end_date):null;
                    $academicsession->save();

                    for($i=1;$i<=14;$i++) {
                        $lecturerweek = new LecturerWeek();
                        $lecturerweek->lecturer_week_name = 'Week '.$i;
                        $lecturerweek->academic_session_id = $academicsession->id;
                        $lecturerweek->lecturer_week_start_date = $request->start_date_week[$i]?Carbon::createFromFormat('d/m/Y', $request->start_date_week[$i]):null;
                        $lecturerweek->lecturer_week_end_date = $request->end_date_week[$i]?Carbon::createFromFormat('d/m/Y', $request->end_date_week[$i]):null;
                        $lecturerweek->save();
                    }
                }

                auditTrail('Create','Academic Calendar','Academic Session',$academicsession->id,$academicsession->academic_session_name.' ('.$academicsession->academic_session_code.')',Auth::user()->users_id);
                session(['successStatus' => 'Successfully create academic session']);
                return response()->json(array('success' => true));

            } catch (QueryException $e) {

                return response()->json(array(
                    'success' => false,
                    'message' => 'Error',
                    'errors' => ['Unable to create.'],
                ), 422);

            }
        }
    }

    public function viewDetail($id)
    {
    	$academicsessions = AcademicSession::find(decrypt($id));
        $groups = AcademicSessionGroup::all();
        $lecturerweeks = LecturerWeek::where('academic_session_id',decrypt($id))->get();
        return view('academicsession.viewdetailAcademicSession',compact('academicsessions','groups','lecturerweeks'));
    }

    public function edit($id)
    {
    	$academicsessions = AcademicSession::find(decrypt($id));
        $groups = AcademicSessionGroup::all();
        $lecturerweeks = LecturerWeek::where('academic_session_id',decrypt($id))->get();
        $model = 'academicsession';
        return view('academicsession.editAcademicSession',compact('academicsessions','groups','lecturerweeks','model'));
    }

    public function update($id,Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required',
            'name' => 'required',
            'description' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ]);

        if($validator->fails())
        {
            if($request->ajax())
            {
                return response()->json(array(
                    'success' => false,
                    'message' => 'There are incorect values in the form!',
                    'errors' => $validator->getMessageBag()->toArray()
                ), 422);
            }

            $this->throwValidationException(
                $request, $validator
            );

        } else {
            $dateRangeError = $this->dateRangeError($request);
            if ($dateRangeError) {
                return response()->json(array(
                    'success' => false,
                    'message' => 'Error',
                    'errors' => [$dateRangeError],
                ), 422);
            }

            try {

                $academicsession = AcademicSession::find(decrypt($id));
                $academicsession->academic_session_code = $request->code;
                $academicsession->academic_session_name = $request->name;
                $academicsession->academic_session_description = $request->description;
                $academicsession->academic_session_group_id = $request->group;
                $academicsession->start_date = Carbon::createFromFormat('d/m/Y', $request->start_date);
                $academicsession->end_date = Carbon::createFromFormat('d/m/Y', $request->end_date);
                $academicsession->save();

                try {
                    LecturerWeek::where('academic_session_id',decrypt($id))->delete();
                } catch (QueryException $e) {
                    return response()->json(array(
                        'success' => false,
                        'message' => 'Unable to update.',
                        'errors' => ['This academic session is being used by other module.'],
                    ), 422);
                }

                for($i=1;$i<=14;$i++) {
                    $lecturerweek = new LecturerWeek();
                    $lecturerweek->lecturer_week_name = 'Week '.$i;
                    $lecturerweek->academic_session_id = $academicsession->id;
                    $lecturerweek->lecturer_week_start_date = $request->start_date_week[$i]?Carbon::createFromFormat('d/m/Y', $request->start_date_week[$i]):null;
                    $lecturerweek->lecturer_week_end_date = $request->end_date_week[$i]?Carbon::createFromFormat('d/m/Y', $request->end_date_week[$i]):null;
                    $lecturerweek->save();
                }

                auditTrail('Edit','Academic Calendar','Academic Session',$academicsession->id,$academicsession->academic_session_name.' ('.$academicsession->academic_session_code.')',Auth::user()->users_id);
                session(['successStatus' => 'Successfully update academic session']);
                return response()->json(array('success' => true));

            } catch (QueryException $e) {

                return response()->json(array(
                    'success' => false,
                    'message' => 'Unable to save.',
                    'errors' => ['Error on saving data.'],
                ), 422);
            }
        }
    }

    public function delete(Request $request)
    {
    	$academicsession = AcademicSession::find(decrypt($request->id));

        try {
            LecturerWeek::where('academic_session_id',decrypt($request->id))->delete();
            auditTrail('Delete','Academic Calendar','Academic Session',$academicsession->id,$academicsession->academic_session_name.' ('.$academicsession->academic_session_code.')',Auth::user()->users_id);

            $academicsession->delete();
            session(['successStatus' => 'Successfully remove academic session']);
            return response()->json(array('success' => true));

        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to delete.'],
            ), 422);
        }
    }

    public function updateStatus(Request $request)
    {
       $academicsession = AcademicSession::find(decrypt($request->id));

        $academicsession->isActive = $request->status;

        try {
            $academicsession->save();

            auditTrail('Edit status','Academic Calendar','Academic Session',$academicsession->id,$academicsession->academic_session_name.' ('.$academicsession->academic_session_code.')',Auth::user()->users_id);
            session(['successStatus' => 'Successfully update status academic session']);
            return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to update.'],
            ), 422);
        }
    }

    // public function generate(Request $request){
    //     $academicsession = AcademicSession::find(decrypt($request->id));

    //     $startdate = new DateTime($academicsession->start_date);
    //     $enddate = new DateTime($academicsession->end_date);

    //     $firstweek = intval($startdate->format('W'));
    //     $endweek = intval($enddate->format('W'));

    //     $firstyear = intval($startdate->format('Y'));
    //     $endyear = intval($enddate->format('Y'));

    //     $startdateweek = $startdate->setISODate($startdateyear, 53);
    //     $startdatelastweek = ($startdateweek->format("W") === "53" ? 53 : 52);

    //     $lastweek = $lastweek + ($startdatelastweek-$firstweek);

    //     if(intval($enddate->format('Y')) != intval($startdate->format('Y'))) {
    //         $yeardiff = intval($enddate->format('Y')) - intval($startdate->format('Y'));
    //         for($i=0;$i<$yeardiff-1;$i++) {
    //             $year = intval($startdate->format('Y')) + $i;
    //             $date = new DateTime;
    //             $date->setISODate($year, 53);
    //             $lastweek = $lastweek + ($date->format("W") === "53" ? 53 : 52);
    //         }
    //     }

    //     $firstdate = $startdate;
    //     $index = 1;
    //     for($i=0;$i<$lastweek;$i++) {
    //         $year = intval($firstdate->format('Y'));
    //         $timestamp = mktime( 0, 0, 0, 1, 1,  $year ) + ( $week * 7 * 24 * 60 * 60 );
    //         $timestamp_for_monday = $timestamp - 86400 * ( date( 'N', $timestamp ) - 1 );
    //         $date_for_monday = new DateTime(date('d-m-Y', $timestamp_for_monday));
    //         $lecturerweek = new LecturerWeek();
    //         $lecturerweek->lecturer_week_name = 'Week '.$index;
    //         $lecturerweek->academic_session_id = decrypt($request->id);
    //         if($week == ($firstweek - 1)) {
    //             $lecturerweek->lecturer_week_start_date = $startdate;
    //             $lecturerweek->lecturer_week_end_date = $date_for_monday->modify('+6 days');
    //         } else {
    //             $lecturerweek->lecturer_week_start_date = $date_for_monday;
    //             if($week == ($lastweek - 1)) {
    //                 $lecturerweek->lecturer_week_end_date = $enddate;
    //             } else {
    //                 $lecturerweek->lecturer_week_end_date = $date_for_monday->modify('+6 days');
    //             }
    //         }
    //         $firstdate->modify('+6 days');
    //         $index++;
    //         $lecturerweek->save();
    //     }

    //     session(['successStatus' => 'Successfully generate lecturer week']);
    //     return response()->json(array('success' => true));
    // }

    public function drop(Request $request){
        $lecturerweeks = LecturerWeek::where('academic_session_id',decrypt($request->id));
        $lecturerweeks->delete();
        session(['successStatus' => 'Successfully drop lecturer week']);
        return response()->json(array('success' => true));
    }

    public function getStartEndDate(Request $request){
        $data = AcademicSession::find($request->id);
        return response()->json($data);
    }
}
