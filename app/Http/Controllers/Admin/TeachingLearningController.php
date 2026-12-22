<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\TeachingLearning;
use App\Model\ClassActivity;
use App\Models;
use Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class TeachingLearningController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $teachinglearning = TeachingLearning::all();
        $model = Models::where('sub_components','teachinglearning')->first();
        return view('teachinglearning.viewTeachingLearning', compact('teachinglearning','model'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $classactivity = ClassActivity::all();
        $model = 'teachinglearning';
        return view('teachinglearning.createTeachingLearning', compact('classactivity','model'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validationRule = [
            'classactivity' => 'required',
            'name' => 'required',
            'description' => 'required',
            'slotrequire' => 'required',
            'duration' => ['required', Rule::in(TeachingLearning::ALLOWED_DURATIONS)],
        ];

        $validationMessage = [
            'classactivity.required' => 'Field class activity is required',
            'slotrequire.required' => 'Field slot require is required',
            'duration.required' => 'Field slot duration is required',
            'duration.in' => 'Field slot duration must be 30 to 600 minutes, in steps of 30',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $stored_teachinglearning = TeachingLearning::where('class_activity_id', $request->classactivity)->where('name', 'LIKE', '%'.$request->name.'%')->where('slot_require', $request->slotrequire)->where('slot_duration', $request->duration)->get();

        if (!$stored_teachinglearning->isEmpty()) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Data already existed.'],
            ), 422);
        }
        else {
            $teachinglearning = new TeachingLearning;
            $teachinglearning->name = $request->name;
            $teachinglearning->description = $request->description;
            $teachinglearning->class_activity_id = $request->classactivity;
            $teachinglearning->slot_require = $request->slotrequire;
            $teachinglearning->slot_duration = $request->duration;
            $teachinglearning->save();

            auditTrail('Create','Pre-settings','Teaching & Learning',$teachinglearning->id,$teachinglearning->name,Auth::user()->users_id);
            session(['successStatus' => 'Successfully add teaching & learning']);
            return response()->json(array('success' => true));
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
        $teachinglearning = TeachingLearning::find(decrypt($id));
        $classactivity = ClassActivity::all();
        $model = 'teachinglearning';
        return view('teachinglearning.editTeachingLearning', compact('classactivity','teachinglearning','model'));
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
        $validationRule = [
            'classactivity' => 'required',
            'name' => 'required',
            'description' => 'required',
            'slotrequire' => 'required',
            'duration' => ['required', Rule::in(TeachingLearning::ALLOWED_DURATIONS)],
        ];

        $validationMessage = [
            'classactivity.required' => 'Field class activity is required',
            'slotrequire.required' => 'Field slot require is required',
            'duration.required' => 'Field slot duration is required',
            'duration.in' => 'Field slot duration must be 30 to 600 minutes, in steps of 30',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $teachinglearning = TeachingLearning::find(decrypt($id));

        $teachinglearning->name = $request->name;
        $teachinglearning->description = $request->description;
        $teachinglearning->class_activity_id = $request->classactivity;
        $teachinglearning->slot_require = $request->slotrequire;
        $teachinglearning->slot_duration = $request->duration;
        $teachinglearning->save();

        auditTrail('Edit','Pre-settings','Teaching & Learning',$teachinglearning->id,$teachinglearning->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update teaching & learning']);
        return response()->json(array('success' => true));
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
        $teachinglearning = TeachingLearning::find(decrypt($request->id));
        if (!$teachinglearning) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Teaching and learning activity not found.'],
            ), 422);
        }
        if ($request->status !== 'Y') {
            $usage = $this->usageMessage($teachinglearning->id);
            if ($usage !== null) {
                return response()->json(array(
                    'success' => false,
                    'message' => 'Activity is still in use',
                    'errors' => [$usage],
                ), 422);
            }
        }
        $teachinglearning->isActive = $request->status;

        try {
            $teachinglearning->save();

            auditTrail('Edit status','Pre-settings','Teaching & Learning',$teachinglearning->id,$teachinglearning->name,Auth::user()->users_id);
            session(['successStatus' => 'Successfully update teaching & learning status']);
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
        $teachinglearning = TeachingLearning::find(decrypt($request->id));
        if (!$teachinglearning) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Teaching and learning activity not found.'],
            ), 422);
        }
        $usage = $this->usageMessage($teachinglearning->id);
        if ($usage !== null) {
            return response()->json(array(
                'success' => false,
                'message' => 'Activity is still in use',
                'errors' => [$usage],
            ), 422);
        }

        try {
            auditTrail('Delete','Pre-settings','Teaching & Learning',$teachinglearning->id,$teachinglearning->name,Auth::user()->users_id);

            $teachinglearning->delete();
            session(['successStatus' => 'Successfully remove teaching & learning']);
            return response()->json(array('success' => true));

        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to delete. This activity is still linked to other records.'],
            ), 422);
        }
    }

    /**
     * Return a message when the activity is still linked to other records.
     * Return null when nothing uses the activity.
     */
    private function usageMessage($id)
    {
        $tables = [
            'classes' => ['class', 'classes'],
            'timetable_courses' => ['timetable course', 'timetable courses'],
            'subject_student_groups' => ['subject student group', 'subject student groups'],
            'subject_teaching_learnings' => ['subject activity link', 'subject activity links'],
            'academic_session_classes' => ['academic session class', 'academic session classes'],
        ];
        $parts = [];
        foreach ($tables as $table => $labels) {
            $count = DB::table($table)->where('teaching_learning_id', $id)->count();
            if ($count > 0) {
                $parts[] = $count.' '.($count === 1 ? $labels[0] : $labels[1]);
            }
        }
        if (empty($parts)) {
            return null;
        }
        return 'This activity is still in use by '.implode(', ', $parts).'. Remove those links before you delete or deactivate it.';
    }
}
