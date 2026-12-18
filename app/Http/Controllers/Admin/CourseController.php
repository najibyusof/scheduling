<?php

namespace App\Http\Controllers\Admin;

use App\Model\Course;
use App\Models;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Validator;
use Auth;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $courses = Course::all();
        $model = Models::where('sub_components','subject')->first();
        return view('course.viewCourse',compact('courses','model'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('course.createCourse');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required',
            'name' => 'required',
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

        }
        else {
            try {
                $course = new Course;
                $course->code = $request->code;
                $course->name = $request->name;
                $course->description = $request->description;
                $course->save();

                auditTrail('Create','Pre-settings','Course',$course->id,$course->name.' ('.$course->code.')',Auth::user()->users_id);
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $course = Course::find(decrypt($id));
        return view('course.editCourse', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required',
            'name' => 'required',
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
                $course = Course::find(decrypt($id));
                $course->code = $request->code;
                $course->name = $request->name;
                $course->description = $request->description;
                $course->save();

                auditTrail('Edit','Pre-settings','Course',$course->id,$course->name.' ('.$course->code.')',Auth::user()->users_id);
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
     * Update the status resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateStatus(Request $request)
    {
        $course = Course::find(decrypt($request->id));

        if($request->status == "true")
            $course->isActive = 'N';
        else
            $course->isActive = 'Y';

        try {
            $course->save();

            auditTrail('Create','Pre-settings','Course',$course->id,$course->name.' ('.$course->code.')',Auth::user()->users_id);
            return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to create.'],
            ), 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        try {
            $course = Course::find(decrypt($request->id));
            auditTrail('Delete','Pre-settings','Course',$course->id,$course->name.' ('.$course->code.')',Auth::user()->users_id);
            $course->delete();
            return response()->json(array('success' => true));

        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to delete.'],
            ), 422);
        }
    }
}
