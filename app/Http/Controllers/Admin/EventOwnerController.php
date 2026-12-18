<?php

namespace App\Http\Controllers\Admin;
use App\Model\EventOwner;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models;
use Validator;
use Auth;

class EventOwnerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $eventowners = EventOwner::all();
        $model = Models::where('sub_components','eventowner')->first();
        if ($request->isMethod('POST')) {
            $eventowners = EventOwner::when($request->name, function($query) use ($request) {
                return $query->where('event_owner_name','LIKE','%'.$request->name.'%');
            })->when($request->description, function($query) use ($request) {
                return $query->where('event_owner_description','LIKE','%'.$request->description.'%');
            })->when($request->status, function($query) use ($request) {
                return $query->where('isActive',$request->status);
            })->get();

            $formData['name'] = $request->name;
            $formData['description'] = $request->description;
            $formData['status'] = $request->status;

            return view('eventowner.viewEventOwner',compact('eventowners','model','formData'));
        }
        return view('eventowner.viewEventOwner',compact('eventowners','model'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $model = 'eventowner';
        return view('eventowner.createEventOwner', compact('model'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $duplicateChecker = EventOwner::where("event_owner_name", "LIKE", "%".$request->name."%")
        ->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Activity action by already existed.'],
            ), 422);
        }
        else{
            $eventowner = new EventOwner;
            $eventowner->event_owner_name = $request->name;
            $eventowner->event_owner_description = $request->description;
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:event_owner,event_owner_name',
            'description' => 'required',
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
            try {
                $eventowner->save();

                auditTrail('Create','Academic Calendar','Activity Action By',$eventowner->id,$eventowner->event_owner_name,Auth::user()->users_id);
                session(['successStatus' => 'Successfully create activity action by.']);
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

    /**
     * Display the specified resource.
     *
     * @param  \App\EventOwner  $eventOwner
     * @return \Illuminate\Http\Response
     */
    public function show(EventOwner $eventOwner)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\EventOwner  $eventOwner
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $eventowner = EventOwner::find(decrypt($id));
        $model = 'eventowner';
        return view('eventowner.editEventOwner',compact('eventowner','model'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\EventOwner  $eventOwner
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $duplicateChecker = EventOwner::where("event_owner_name", "LIKE", "%".$request->name."%")
        ->get();

        $eventowner = EventOwner::find(decrypt($id));
        $eventowner->event_owner_name = $request->name;
        $eventowner->event_owner_description = $request->description;

        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:event_owner,event_owner_name,'.decrypt($id),
            'description' => 'required',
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
            try {
                $eventowner->save();

                auditTrail('Edit','Academic Calendar','Activity Action By',$eventowner->id,$eventowner->event_owner_name,Auth::user()->users_id);
                session(['successStatus' => 'Successfully update activity action by.']);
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

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\EventOwner  $eventOwner
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $eventowner = EventOwner::find(decrypt($request->id));

        try {
            auditTrail('Delete','Academic Calendar','Activity Action By',$eventowner->id,$eventowner->event_owner_name,Auth::user()->users_id);

            $eventowner->delete();
            session(['successStatus' => 'Successfully remove activity action by.']);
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
        $eventowner = EventOwner::find(decrypt($request->id));

        $eventowner->isActive = $request->status;

        try {
                $eventowner->save();

                auditTrail('Edit status','Academic Calendar','Activity Action By',$eventowner->id,$eventowner->event_owner_name,Auth::user()->users_id);
                session(['successStatus' => 'Successfully update status activity action by.']);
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
