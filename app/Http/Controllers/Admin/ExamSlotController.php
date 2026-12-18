<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\ExamTimeSlot;
use App\Model\ExamTimeSlotDetail;
use App\Model\CalendarDay;
use App\Model\ExamSlotWeekend;

class ExamSlotController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $timeslots = ExamTimeSlot::all();
        return view('examslot.viewexamslot',compact('timeslots'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $sdays = CalendarDay::all();
        return view('examslot.createexamslot',compact('sdays'));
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
            'name' => 'required',
            'description' => 'required',
            'slotcount' => 'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
            'slotcount.required' => 'Field slot count is required'
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $ts = new ExamTimeSlot;
        $ts->name = $request->name;
        $ts->description = $request->description;
        $ts->slot_count = $request->slotcount;
        $ts->save();

        $chkWeekends = $request->chkWeekend;
        $tSlot = ExamTimeSlot::select('id')->orderBy('id','desc')->first();
        
        foreach ($chkWeekends as $cWeekend){
            $weekend = new ExamSlotWeekend;
            $weekend->exam_time_slot_id = $tSlot->id;
            $weekend->weekend_id = $cWeekend;
            $weekend->save();
        }

        session(['successStatus' => 'Successfully add time slot']);
        return response()->json(array('success' => true));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $timeslots = ExamTimeSlot::find(decrypt($id));
        $weekends = ExamSlotWeekend::where('exam_time_slot_id','=',decrypt($id))->get();
        $sdays = CalendarDay::all();
        $slots = ExamTimeSlotDetail::where('exam_time_slots_id','=',decrypt($id))->orderBy('day_id')->orderBy('start_time')->get();
        return view('examslot.editexamslot',compact('timeslots','slots','sdays','weekends'));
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
            'name' => 'required',
            'description' => 'required',
            'slotcount' => 'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
            'slotcount.required' => 'Field slot count is required'
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $start1 = $request->start1;
        $start2 = $request->start2;
        $start3 = $request->start3;
        $start4 = $request->start4;
        $start5 = $request->start5;
        $start6 = $request->start6;
        $start7 = $request->start7;

        $ts = ExamTimeSlot::find(decrypt($id));
        $ts->name = $request->name;
        $ts->description = $request->description;
        $ts->slot_count = $request->slotcount;
        $ts->save();

        $tmp = ExamTimeSlotDetail::where('exam_time_slots_id','=',decrypt($id));
        $tmp->delete();
        
        if ($start1){
            foreach ($start1 as $st){
                $tsd = new ExamTimeSlotDetail;
                $tsd->exam_time_slots_id = $ts->id;
                $tsd->day_id = 1;
                $tsd->start_time = $st;
                $tsd->save();
            }
        }

        if ($start2){
            foreach ($start2 as $st){
                $tsd = new ExamTimeSlotDetail;
                $tsd->exam_time_slots_id = $ts->id;
                $tsd->day_id = 2;
                $tsd->start_time = $st;
                $tsd->save();
            }
        }

        if ($start3){
            foreach ($start3 as $st){
                $tsd = new ExamTimeSlotDetail;
                $tsd->exam_time_slots_id = $ts->id;
                $tsd->day_id = 3;
                $tsd->start_time = $st;
                $tsd->save();
            }
        }

        if ($start4){
            foreach ($start4 as $st){
                $tsd = new ExamTimeSlotDetail;
                $tsd->exam_time_slots_id = $ts->id;
                $tsd->day_id = 4;
                $tsd->start_time = $st;
                $tsd->save();
            }
        }

        if ($start5){
            foreach ($start5 as $st){
                $tsd = new ExamTimeSlotDetail;
                $tsd->exam_time_slots_id = $ts->id;
                $tsd->day_id = 5;
                $tsd->start_time = $st;
                $tsd->save();
            }
        }

        if ($start6){
            foreach ($start6 as $st){
                $tsd = new ExamTimeSlotDetail;
                $tsd->exam_time_slots_id = $ts->id;
                $tsd->day_id = 6;
                $tsd->start_time = $st;
                $tsd->save();
            }
        }

        if ($start7){
            foreach ($start7 as $st){
                $tsd = new ExamTimeSlotDetail;
                $tsd->exam_time_slots_id = $ts->id;
                $tsd->day_id = 7;
                $tsd->start_time = $st;
                $tsd->save();
            }
        }
        
        $chkWeekends = $request->chkWeekend;
        $weekends = ExamSlotWeekend::where('exam_time_slot_id','=',decrypt($id));
        $weekends->delete();
        
        foreach ($chkWeekends as $cWeekend){
            $weekend = new ExamSlotWeekend;
            $weekend->exam_time_slot_id = decrypt($id);
            $weekend->weekend_id = $cWeekend;
            $weekend->save();
        }

        session(['successStatus' => 'Successfully update time slot']);
        return response()->json(array('success' => true));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $tmp = ExamTimeSlotDetail::where('exam_time_slots_id','=',decrypt($request->id));
        $tmp->delete();
        
        $ts = ExamTimeSlot::find(decrypt($request->id));
        $ts->delete();
        session(['successStatus' => 'Successfully drop time slot']);
        return response()->json(array('success' => true));
    }
}
