<?php

namespace App\Http\Controllers\Admin;
use App\Model\AcademicCalendar;
use App\Model\AcademicCalendarActivity;
use App\Model\AcademicCalendarBatch;
use App\Model\AcademicSession;
use App\Model\ActivityType;
use App\Model\EventOwner;
use App\Model\Batch;
use App\Model\Year;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Models;
use GuzzleHttp\Client;

class AcademicCalendarController extends Controller
{
    //
    public function view()
    {
        $academicCalendars = AcademicCalendar::all();
        $years = Year::all();
        $model = Models::where('sub_components','academiccalendar')->first();
    	return view('academiccalendar.view_academic_calendar',compact('academicCalendars','years','model'));
    }

    public function search(Request $request)
    {
        $academicCalendars = AcademicCalendar::all();
        $years = Year::all();
        return view('academiccalendar.view_academic_calendar',compact('academicCalendars','years'));
    }

    public function create()
    {
        $academicSessions = AcademicSession::orderBy('academic_session_name','ASC')->get();
        $years = Year::all();
        $model = 'academiccalendar';
    	return view('academiccalendar.add_academic_calendar',compact('academicSessions','years','model'));
    }

    public function store(Request $request)
    {
        $validationRule = [
        'name'=> 'required',
            'description'=>'required',
            'year'=>'required',
            'session'=>'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
            'year.required' => 'Field year is required',
            'session.required' => 'Field session is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $duplicateChecker = AcademicCalendar::where("academic_calendar_name", "LIKE", "%".$request->name."%")
        ->where("academic_calendar_year_id", $request->year)
        ->where("academic_session_id", $request->session)
        ->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Academic calendar already existed.'],
            ), 422);
        }
        else{
            $academic = new AcademicCalendar;
            $academic->academic_calendar_id = generateId('AC','academic_calendar','academic_calendar_id');
            $academic->academic_calendar_name = $request->name;
            $academic->academic_calendar_year_id = $request->year;
            $academic->academic_calendar_description= $request->description;
            $academic->academic_session_id = $request->session;
            $academic->isActive = 'N';
            $academic->save();
        }

        auditTrail('Create','Academic Calendar','Academic Calendar',$academic->academic_calendar_id,$academic->academic_calendar_name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully add academic calendar']);
        return response()->json(array('success' => true,'id'=>$academic->academic_calendar_id));
    }

    public function edit($id)
    {
    	$academic = AcademicCalendar::find(decrypt($id));
        $academicSessions = AcademicSession::orderBy('academic_session_name','ASC')->get();
        $years = Year::all();
        $model = 'academiccalendar';
    	return view('academiccalendar.edit_academic_calendar',compact('academic','academicSessions','years','model'));
    }


    public function update($id,Request $request)
    {
        $validationRule = [
            'name'=> 'required',
            'description'=>'required',
            'year'=>'required',
            'session'=>'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
            'year.required' => 'Field year is required',
            'session.required' => 'Field session is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $academic = AcademicCalendar::find(decrypt($id));
        $academic->academic_calendar_name = $request->name;
        $academic->academic_calendar_year_id = $request->year;
        $academic->academic_calendar_description= $request->description;
        $academic->academic_session_id = $request->session;
        $academic->save();

        auditTrail('Edit','Academic Calendar','Academic Calendar',$academic->academic_calendar_id,$academic->academic_calendar_name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update academic calendar']);
        return response()->json(array('success' => true));
    }

    public function duplicate(Request $request)
    {
    	$academic = AcademicCalendar::find(decrypt($request->id));
        $activitys = AcademicCalendarActivity::where('academic_calendar_id',decrypt($request->id))->get();
        $newacademic = new AcademicCalendar();
        $newacademic = $academic->replicate();
        $newacademic->academic_calendar_id = generateId('AC','academic_calendar','academic_calendar_id');
        $newacademic->academic_calendar_name = 'Copy of '.$academic->academic_calendar_name;

        try {
            $newacademic->save();
            foreach($activitys as $activity){
                $newactivity = new AcademicCalendarActivity();
                $newactivity = $activity->replicate();
                $newactivity->academic_calendar_activity_id = generateId('AT','academic_calendar_activity','academic_calendar_activity_id');
                $newactivity->academic_calendar_id =  $newacademic->academic_calendar_id;
                $newactivity->save();
            }

            auditTrail('Duplicate','Academic Calendar','Academic Calendar',$newacademic->academic_calendar_id,$newacademic->academic_calendar_name,Auth::user()->users_id);
            session(['successStatus' => 'Successfully duplicate academic calendar']);
            return response()->json(array('success' => true));

        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to delete.'],
            ), 422);
        }
    }

    public function delete(Request $request)
    {
        $academic = AcademicCalendar::find(decrypt($request->id));
        $activitys = AcademicCalendarActivity::where('academic_calendar_id',decrypt($request->id))->get();

        try {
            auditTrail('Delete','Academic Calendar','Academic Calendar',$academic->academic_calendar_id,$academic->academic_calendar_name,Auth::user()->users_id);
            foreach($activitys as $activity){
                $activity->delete();
            }

            $academic->delete();
            session(['successStatus' => 'Successfully remove academic calendar']);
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
        $academic = AcademicCalendar::find(decrypt($request->id));
        $academic->isActive = $request->status;

        try {
            auditTrail('Edit status','Academic Calendar','Academic Calendar',$academic->academic_calendar_id,$academic->academic_calendar_name,Auth::user()->users_id);

            $academic->save();
            session(['successStatus' => 'Successfully update academic calendar status']);
            return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to update status.'],
            ), 422);
        }
    }



    public function UpdateAcademicCalendarSlim()
    {
        $client = new Client(['base_uri' => env('SLIM_API_URL')]);
            $form = [
                'username' => env('SLIM_API_USER'),
                'password' => env('SLIM_API_PASS')
            ];
            $responseLogin = $client->request('POST', '/api/login', ['form_params' => $form])->getBody()->getContents();
            $token = json_decode($responseLogin)->token;
            $headers = [
                'Authorization' => 'Bearer ' . $token,
                'Accept'        => 'application/json',
            ];

           $academic_session = AcademicSession::all();
           $academic_calendar_tss = AcademicCalendar::with('programme')->get();
           $academic_calendar_batches = AcademicCalendarBatch::with('batches')->get();
           $activity_types = ActivityType::all();
           $event_owner = EventOwner::all();
           $academic_calendar_activity = AcademicCalendarActivity::all();

           $arr = array('academic_session' => $academic_session, 'academic_calendar_tss' => $academic_calendar_tss, 'academic_calendar_batches' => $academic_calendar_batches, 'activity_types' => $activity_types, 'event_owner' => $event_owner,'academic_calendar_activity' => $academic_calendar_activity);

           $data = json_encode($arr);

           $response = $client->request('POST', '/api/saveAcademicCalendar', ['headers' => $headers, 'body' => $data])->getBody()->getContents();

        return response()->json([
            'message' => 'Successfully update data!'
        ]);
    }

    public function searchBatchModal($id){
        $academic = AcademicCalendar::find($id);
        $batches = Batch::where('isActive','=','Y')->get();
        $academicbatches = AcademicCalendarBatch::where('academic_calendar_id','=',$id)->get();
        return \View::make('academiccalendar.addbatchmodal',compact('academic','batches','academicbatches'))->render();
    }

    public function storeBatch(Request $request)
    {
        $cbatches = $request->cgroup;
        foreach ($cbatches as $cbatch){
            $batch = new AcademicCalendarBatch;
            $batch->academic_calendar_id = decrypt($request->id);
            $batch->batch_id = $cbatch;
            $batch->save();
        }

        return response()->json(['message' => 'Successfully add batch!']);
    }

    public function viewBatch(Request $request){
        $data = AcademicCalendarBatch::with('academic','batches')->when($request->get('id'), function ($query) use ($request) {
            return $query->where('academic_calendar_id','=',decrypt($request->get('id')));
        });

        if($request->ajax() && $request->has('src') && $request->get('src') == "datatable"){
            $total = AcademicCalendarBatch::count();
            $filtered = $data->count();

            $data = $data->when($request->input('length'), function ($query) use ($request) {
                return $query->limit($request->get('length'));
            })->
            when($request->input('start'), function ($query) use ($request) {
                return $query->offset($request->get('start'));
            })->get();

            return response()->json([
                'data' => $data ,
                'recordsTotal' =>  $total,
                'recordsFiltered' => $filtered ,
                'draw' => $request->draw
            ]);
        }

        $datas = $data->get();

        if($request->has('ajax') && $request->input('ajax') == true)
            return response()->json($datas);

        return $datas;
    }

    public function deleteBatch($id){
        $batches = AcademicCalendarBatch::find($id);
        $spid = $batches->academic_calendar_id;
        $batches->delete();

        session(['successStatus' => 'Successfully remove batch']);

        return redirect('/admin/academiccalendar/edit/'.encrypt($spid))->with('successStatus', 'Successfully remove batch');
    }
}
