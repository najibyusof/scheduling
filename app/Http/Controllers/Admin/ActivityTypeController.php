<?php

namespace App\Http\Controllers\Admin;
use App\Model\ActivityType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models;
use Validator;
use Auth;

class ActivityTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $activitytypes = ActivityType::orderBy('activity_type_display_order','asc')->get();
        $model = Models::where('sub_components','activitytype')->first();

        if ($request->isMethod('POST')) {
            $activitytypes = ActivityType::when($request->name, function($query) use ($request) {
                return $query->where('activity_type_name','LIKE','%'.$request->name.'%');
            })->when($request->description, function($query) use ($request) {
                return $query->where('activity_type_description','LIKE','%'.$request->description.'%');
            })->when($request->display_order, function($query) use ($request) {
                return $query->where('activity_type_display_order',$request->display_order);
            })->when($request->status, function($query) use ($request) {
                return $query->where('isActive',$request->status);
            })->orderBy('activity_type_display_order','asc')->get();

            $formData['name'] = $request->name;
            $formData['description'] = $request->description;
            $formData['display_order'] = $request->display_order;
            $formData['status'] = $request->status;

            return view('activitytype.viewActivityType',compact('activitytypes','model','formData'));
        }
        return view('activitytype.viewActivityType',compact('activitytypes','model'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $model = 'activitytype';
        return view('activitytype.createActivityType', compact('model'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $duplicateChecker = ActivityType::where("activity_type_name", "LIKE", "%".$request->name."%")
        ->where("activity_type_display_order", $request->display_order)
        ->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Activity type already existed.'],
            ), 422);
        }
        else{
            $activitytype = new ActivityType;
            $activitytype->activity_type_name = $request->name;
            $activitytype->activity_type_description = $request->description;
            $activitytype->activity_type_display_order = $request->display_order;
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:activity_types,activity_type_name',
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
                $activitytype->save();

                auditTrail('Create','Academic Calendar','Academic Activity Type',$activitytype->id,$activitytype->activity_type_name,Auth::user()->users_id);
                session(['successStatus' => 'Successfully create academic activity type']);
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
     * @param  \App\ActivityType  $activityType
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\ActivityType  $activityType
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $activitytype = ActivityType::find(decrypt($id));
        $model = 'activitytype';
        return view('activitytype.editActivityType',compact('activitytype', 'model'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\ActivityType  $activityType
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $activitytype = ActivityType::find(decrypt($id));
        $activitytype->activity_type_name = $request->name;
        $activitytype->activity_type_description = $request->description;
        $activitytype->activity_type_display_order = $request->display_order;

        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:activity_types,activity_type_name,'.decrypt($id),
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
                $activitytype->save();

                auditTrail('Edit','Academic Calendar','Academic Activity Type',$activitytype->id,$activitytype->activity_type_name,Auth::user()->users_id);
                session(['successStatus' => 'Successfully update academic activity type']);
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
     * @param  \App\ActivityType  $activityType
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $activitytype = ActivityType::find(decrypt($request->id));

        try {
            auditTrail('Delete','Academic Calendar','Academic Activity Type',$activitytype->id,$activitytype->activity_type_name,Auth::user()->users_id);

            $activitytype->delete();
            session(['successStatus' => 'Successfully remove academic activity type']);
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
         $activitytype = ActivityType::find(decrypt($request->id));

        $activitytype->isActive = $request->status;

        try {
            $activitytype->save();

            auditTrail('Edit status','Academic Calendar','Academic Activity Type',$activitytype->id,$activitytype->activity_type_name,Auth::user()->users_id);
            session(['successStatus' => 'Successfully update status academic activity type']);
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
