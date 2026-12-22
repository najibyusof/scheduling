<?php

use Illuminate\Support\Facades\DB;
use App\Model\TimetableAudit;
use App\Model\AuditTrail;
use App\Model\SubjectActivity;
use App\Model\LecturerWeek;
use Carbon\Carbon;

	function integrationEnabled($key,$default=true){
		try {
			if (!\Illuminate\Support\Facades\Schema::hasTable('settings')){
				return $default;
			}
			return \App\Model\Setting::enabled($key);
		} catch (\Throwable $e) {
			return $default;
		}
	}

	function generateId($prefix,$table,$field)
	{
	    $id = DB::select("SELECT concat(concat('".$prefix."',date_format(curdate(),'%Y%m%d')),right(concat('00000',cast((right(IFNULL(max(".$field."),0),5) + 1) as char)),5)) as 'ID'
	                        FROM `".$table."`
	                        WHERE substring(".$field.", 3 ,8) = date_format(curdate(),'%Y%m%d')
	                        AND ".$field." != '';");

	    return $id[0]->ID;
	}

	function getDomainName($id){
		$domainName = DB::table('domain')
						->where('id',$id)
						->pluck('domain_name')
						->first();
		return $domainName;
	}

	function getCalendarHoliday($year){
		$result = DB::table('calendar_holiday as ch')
					->join('holiday','holiday.id','=','ch.holiday_id')
					->select(DB::raw('DATE_FORMAT(ch.holiday_start_date, "%d-%b-%Y") as holiday_start_date'), DB::raw('DATE_FORMAT(ch.holiday_end_date, "%d-%b-%Y") as holiday_end_date'), 'holiday.holiday_name', 'ch.calendar_holiday_id')
					->where('ch.holiday_year',$year)
					->get();
		return $result;
	}

	function getCalendarHolidayState($id){
		$result = DB::table('state')->whereIn('state_code', function($query) use($id) {
			$query->select('state_code')->from('calendar_holiday_state')->where('calendar_holiday_id',$id);
		})->get();
		return $result;
	}

	function sameDayExist($ttc,$day,$subject,$group,$activity,$start,$end,$patern){
		$remark = 'Checking slot for [Day : '.getdayName($day).', Subject : '.getSubjectName($subject).', Group : '.getClassName($group).', Activity : '.getActivityName($activity).', Start Date : '.$start.', End Date : '.$end.']';
		$result = DB::table('timetable_details')->where([
						['day_id','=',$day],
						['subject_id','=',$subject],
						['group_id','=',$group],
						['class_activity_id','=',$activity]
					  ])->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
						->first();
		if($result){
			if ($patern==1 || $patern==2){
				timetableAudit($ttc,4,$remark,'Y');
				return true;
			} else {
				timetableAudit($ttc,4,$remark,'N');
				return false;
			}			
		} else {
			timetableAudit($ttc,4,$remark,'N');
			return false;
		}
	}

	function lecturerExist($ttc,$day,$slot,$lecturer,$require,$start,$end,$patern,$academicsession,&$weekavailable){
		$remark = 'Checking slot for [Day : '.getdayName($day).', Slot : '.getSlotName($slot).', Lecturer : '.getLecturerName($lecturer).', Require : '.$require.', Start Date : '.$start.', End Date : '.$end.']';

		$result = null;
		$arrSlot = array();
		if($require>1){
			for ($a=0;$a<$require;$a++){
				$pslot = $slot + $a;
				$exist = DB::table('slots')->where('id','=',$pslot)->first();
				if(!$exist){
					timetableAudit($ttc,9,$remark,'Y');
					return true;
				} else {
					$oneresult = DB::table('timetable_details')->where([
						['day_id','=',$day],
						['lecturer_id','=',$lecturer],
						['slot_id','=',$pslot]
					  ])->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
						  ->select('slot_date','subject_id','class_activity_id')
						  ->orderBy('slot_date','ASC')->first();
					
					if($oneresult){
						if ($patern==1 || $patern==2){
							timetableAudit($ttc,9,$remark,'Y');
							return true;
						} else {
							$result = DB::table('timetable_details')->where([
								['day_id','=',$day],
								['lecturer_id','=',$lecturer],
								['slot_id','=',$pslot]
							  ])->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
								  ->select('slot_date','subject_id','class_activity_id')
								  ->orderBy('slot_date','ASC')->get();

							if (checkFortnightly($academicsession,$result,$weekavailable,$remark)){
								timetableAudit($ttc,9,$remark,'Y');
								return true;
							}
						}
					}
				}
			}
		} else {
			$oneresult = DB::table('timetable_details')->where([
							['day_id','=',$day],
							['lecturer_id','=',$lecturer],
							['slot_id','=',$slot]
						  ])->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
							->select('slot_date','subject_id','class_activity_id')
							->orderBy('slot_date','ASC')->first();
			
			if($oneresult){
				if ($patern==1 || $patern==2){
					timetableAudit($ttc,9,$remark,'Y');
					return true;
				} else {
					$result = DB::table('timetable_details')->where([
						['day_id','=',$day],
						['lecturer_id','=',$lecturer],
						['slot_id','=',$slot]
					  ])->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
						->select('slot_date','subject_id','class_activity_id')
						->orderBy('slot_date','ASC')->get();

					if (checkFortnightly($academicsession,$result,$weekavailable,$remark)){
						timetableAudit($ttc,9,$remark,'Y');
						return true;
					}
				}
			}
		}

		timetableAudit($ttc,9,$remark,'N');
		return false;
	}

	function groupExist($ttc,$day,$slot,$group,$require,$start,$end,$patern,$academicsession,&$weekavailable){
		$remark = 'Checking slot for [Day : '.getdayName($day).', Slot : '.getSlotName($slot).', Group : '.getClassName($group).', Require : '.$require.', Start Date : '.$start.', End Date : '.$end.']';

		$arrSlot = array();
		if($require>1){
			for ($a=0;$a<$require;$a++){
				$pslot = $slot + $a;
				$exist = DB::table('slots')->where('id','=',$pslot)->first();
				if(!$exist){
					timetableAudit($ttc,10,$remark,'Y');
					return true;
				} else {
					$oneresult = DB::table('timetable_details')->where([
							['day_id','=',$day],
							['group_id','=',$group],
							['slot_id','=',$pslot]
						  ])->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
							->select('slot_date','subject_id','class_activity_id')
							->orderBy('slot_date','ASC')->first();

					if($oneresult){
						if ($patern==1 || $patern==2){
							timetableAudit($ttc,10,$remark,'Y');
							return true;
						} else {
							$result = DB::table('timetable_details')->where([
								['day_id','=',$day],
								['group_id','=',$group],
								['slot_id','=',$pslot]
							  ])->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
								->select('slot_date','subject_id','class_activity_id')
								->orderBy('slot_date','ASC')->get();

							if (checkFortnightly($academicsession,$result,$weekavailable,$remark)){
								timetableAudit($ttc,10,$remark,'Y');
								return true;
							}
						}
					}
				}
			}
		} else {
			$oneresult = DB::table('timetable_details')->where([
							['day_id','=',$day],
							['group_id','=',$group],
							['slot_id','=',$slot]
						  ])->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
						  	->select('slot_date','subject_id','class_activity_id')
						  	->orderBy('slot_date','ASC')->first();

			if($oneresult){
				if ($patern==1 || $patern==2){
					timetableAudit($ttc,10,$remark,'Y');
					return true;
				} else {
					$result = DB::table('timetable_details')->where([
						['day_id','=',$day],
						['group_id','=',$group],
						['slot_id','=',$slot]
					  ])->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
						  ->select('slot_date','subject_id','class_activity_id')
						  ->orderBy('slot_date','ASC')->get();

					if (checkFortnightly($academicsession,$result,$weekavailable,$remark)){
						timetableAudit($ttc,10,$remark,'Y');
						return true;
					}
				}
			}
		}

		timetableAudit($ttc,10,$remark,'N');
		return false;
	}

	function classExist($ttc,$day,$slot,$room,$require,$start,$end,$patern,$academicsession,&$weekavailable,$class){
		DB::enableQueryLog();
		$s = new Carbon($start);
		$e = new Carbon($end);
		$remark = 'Checking slot for [Day : '.getdayName($day).', Slot : '.getSlotName($slot).', Room : '.getRoomName($room).', Require : '.$require.', Start Date : '.$start.', End Date : '.$end.'] '.$s.' - '.$e ;

		$studentGroups = getClassStudentGroups($class);
		
		if($require>1){
			for ($a=0;$a<$require;$a++){
				$pslot = $slot + $a;
				$exist = DB::table('slots')->where('id','=',$pslot)->first();
				if(!$exist){
					$remark .= ' Slot not available['.$pslot.'] ';
					timetableAudit($ttc,8,$remark,'Y');
					return true;
				} else {
					$oneresult = DB::table('timetable_details')->where([
						['day_id','=',$day],
						['room_id','=',$room],
						['slot_id','=',$pslot]
					  ])->whereIn('group_id', function($query) use ($studentGroups){
						$query->select('class_id')->from('class_student_groups')
						->whereIn('group_id', function($query1) use ($studentGroups){
							$query1->select('id')->from('group')->whereIn('group_name',$studentGroups->pluck('group_name'));
						});
					})->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
						  ->select('slot_date','subject_id','class_activity_id')
						  ->orderBy('slot_date','ASC')->first();

					if($oneresult){
						if ($patern==1 || $patern==2){
							$remark .= ' Patern@ ['.$patern.'] ';
							timetableAudit($ttc,8,$remark,'Y');
							return true;
						} else {
							$result = DB::table('timetable_details')->where([
								['day_id','=',$day],
								['room_id','=',$room],
								['slot_id','=',$pslot]
							])->whereIn('group_id', function($query) use ($studentGroups){
								$query->select('class_id')->from('class_student_groups')
								->whereIn('group_id', function($query1) use ($studentGroups){
									$query1->select('id')->from('group')->whereIn('group_name',$studentGroups->pluck('group_name'));
								});
							})->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
								  ->select('slot_date','subject_id','class_activity_id')
								  ->orderBy('slot_date','ASC')->get();

							if (checkFortnightly($academicsession,$result,$weekavailable,$remark)){
								timetableAudit($ttc,8,$remark,'Y');
								return true;
							}
						}
					} else {
						$oneresult = DB::table('timetable_details')->where([
							['day_id','=',$day],
							['room_id','=',$room],
							['slot_id','=',$pslot]
						  ])->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
							  ->select('slot_date','subject_id','class_activity_id')
							  ->orderBy('slot_date','ASC')->first();
						
						if($oneresult){
							if ($patern==1 || $patern==2){
								$remark .= ' Patern# ['.$patern.'] ';
								timetableAudit($ttc,8,$remark,'Y');
								return true;
							} else {
								$result = DB::table('timetable_details')->where([
									['day_id','=',$day],
									['room_id','=',$room],
									['slot_id','=',$pslot]
								  ])->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
									  ->select('slot_date','subject_id','class_activity_id')
									  ->orderBy('slot_date','ASC')->get();

								if (checkFortnightly($academicsession,$result,$weekavailable,$remark)){
									timetableAudit($ttc,8,$remark,'Y');
									return true;
								}
							}
						} else {
							$remark .= ' No Result Found ';
						}
					}
				}
			}
		} else {
			$oneresult = DB::table('timetable_details')->where([
							['day_id','=',$day],
							['room_id','=',$room],
							['slot_id','=',$slot]
						  ])->whereIn('group_id', function($query) use ($studentGroups){
							$query->select('class_id')->from('class_student_groups')
							->whereIn('group_id', function($query1) use ($studentGroups){
								$query1->select('id')->from('group')->whereIn('group_name',$studentGroups->pluck('group_name'));
							});
						})->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
						  	->select('slot_date','subject_id','class_activity_id')
							->orderBy('slot_date','ASC')->first();
			
			if($oneresult){
				if ($patern==1 || $patern==2){
					$remark .= ' Patern ['.$patern.'] ';
					timetableAudit($ttc,8,$remark,'Y');
					return true;
				} else {
					$result = DB::table('timetable_details')->where([
						['day_id','=',$day],
						['room_id','=',$room],
						['slot_id','=',$slot]
					  ])->whereIn('group_id', function($query) use ($studentGroups){
						$query->select('class_id')->from('class_student_groups')
						->whereIn('group_id', function($query1) use ($studentGroups){
							$query1->select('id')->from('group')->whereIn('group_name',$studentGroups->pluck('group_name'));
						});
					})->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
						  ->select('slot_date','subject_id','class_activity_id')
						->orderBy('slot_date','ASC')->get();

					if (checkFortnightly($academicsession,$result,$weekavailable,$remark)){
						timetableAudit($ttc,8,$remark,'Y');
						return true;
					}
				}
			} else {
				$oneresult = DB::table('timetable_details')->where([
					['day_id','=',$day],
					['room_id','=',$room],
					['slot_id','=',$slot]
				  ])->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
					  ->select('slot_date','subject_id','class_activity_id')
					  ->orderBy('slot_date','ASC')->first();
				
				if($oneresult){
					if ($patern==1 || $patern==2){
						$remark .= ' Patern# ['.$patern.'] ';
						timetableAudit($ttc,8,$remark,'Y');
						return true;
					} else {
						$result = DB::table('timetable_details')->where([
							['day_id','=',$day],
							['room_id','=',$room],
							['slot_id','=',$slot]
						  ])->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
							  ->select('slot_date','subject_id','class_activity_id')
							  ->orderBy('slot_date','ASC')->get();

						if (checkFortnightly($academicsession,$result,$weekavailable,$remark)){
							timetableAudit($ttc,8,$remark,'Y');
							return true;
						}
					}
				} else {
					$remark .= ' No Result Found ';
				}
			}
		}

		timetableAudit($ttc,8,$remark,'N');
		return false;
	}

	function getClassStudentGroups($class){
		static $cache = array();
		if (!array_key_exists($class,$cache)){
			$cache[$class] = DB::table('group')->select('group_name')->whereIn('id', function($query) use ($class){
				$query->select('group_id')->from('class_student_groups')->where('class_id',$class);
			})->get();
		}
		return $cache[$class];
	}

	function checkStudentGroup($ttc,$day,$slot,$class,$require,$start,$end,$patern,$academicsession,&$weekavailable){
		$remark = 'Checking student group for [Day : '.getDayName($day).', Slot : '.getSlotName($slot).', Class ID : '.getClassName($class).', Start Date : '.$start.', End Date : '.$end.']';
		$studentGroups = getClassStudentGroups($class);

		if (sizeof($studentGroups)){
			$pslot = $slot;
			if($require>1){
				for ($a=0;$a<$require;$a++){
					$pslot = $slot + $a;
					$exist = DB::table('slots')->where('id','=',$pslot)->first();
					if(!$exist){
						timetableAudit($ttc,12,$remark,'Y');
						return true;
					} else {
						$db = DB::table('timetable_details')->select('slot_date','subject_id','class_activity_id')
						->where('day_id',$day)
						->where('slot_id',$pslot)
						->whereIn('group_id', function($query) use ($studentGroups){
							$query->select('class_id')->from('class_student_groups')
							->whereIn('group_id', function($query1) use ($studentGroups){
								$query1->select('id')->from('group')->whereIn('group_name',$studentGroups->pluck('group_name'));
							});
						})->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))->orderBy('slot_date','ASC');

						if ($db->first()){
							if ($patern==1 || $patern==2){
								timetableAudit($ttc,12,$remark,'Y');
								return true;
							} else {

								if (checkFortnightly($academicsession,$db->get(),$weekavailable,$remark)){
									timetableAudit($ttc,12,$remark,'Y');
									return true;
								}
							}							
						}
					}
				}
			} else {
				$db = DB::table('timetable_details')->select('slot_date','subject_id','class_activity_id')
				->where('day_id',$day)
				->where('slot_id',$slot)
				->whereIn('group_id', function($query) use ($studentGroups){
					$query->select('class_id')->from('class_student_groups')->whereIn('group_id',$studentGroups->pluck('group_id'));
				})->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))->orderBy('slot_date','ASC');

				if ($db->first()){
					if ($patern==1 || $patern==2){
						timetableAudit($ttc,12,$remark,'Y');
						return true;
					} else {
						if (checkFortnightly($academicsession,$db->get(),$weekavailable,$remark)){
							timetableAudit($ttc,12,$remark,'Y');
							return true;
						}
					}
				}
			}
		}

		timetableAudit($ttc,12,$remark,'N');
		return false;
	}

	function checkFortnightly($academicsession,$arrs,&$weekavailable,&$remark){
		$lws = LecturerWeek::where('academic_session_id',$academicsession)->select('lecturer_week_start_date','lecturer_week_end_date')->get();
		$pc = 0;
		if ($weekavailable==2){
			$week1 = 1;
		} else {
			$week1 = 0;
		}
		
		$log = ' --- Checking Fortnight scenario : weekavailable='.$weekavailable;

		foreach($arrs as $arr){
			$log .= ' Slot Date: '.$arr->slot_date.' ';
		}

		foreach($lws as $lw){
			if($week1==1 && $pc==0){
				$pc++;
				continue;
			}
			$sdate = new Carbon($lw->lecturer_week_start_date);
			$edate = new Carbon($lw->lecturer_week_end_date);
			$processDate = $sdate;
			$finish=false;
			
			while ($finish==false){
				foreach($arrs as $arr){
					$compareDate = new Carbon($arr->slot_date);
					$log .= '  '.$compareDate.' compare with '.$processDate;
					if ($compareDate->equalTo($processDate)){
						if ($week1==0){
							$week1=1;
							$weekavailable=2;
							$log .= '  Jumpa Week 1';
						} else {
							$weekavailable=0;							
							$log .= '  Jumpa Week 2';
							$remark .= $log;
							return true;
						}
						$finish = true;
						break;
					}
				}
				$processDate = $sdate->addDays(1);
				if ($processDate->greaterThan($edate)){
					if ($week1==0){
						$remark .= $log;
						return false;
					}
					$finish = true;
				}
			}

			$pc++;
			if ($pc==2){
				break;
			}
		}

		$remark .= $log;
		return false;
	}

	function checkProgram($ttc,$day,$slot,$class,$require,$start,$end){
		$remark = 'Checking program for [Day : '.getDayName($day).', Slot : '.getSlotName($slot).', Class ID : '.getClassName($class).', Start Date : '.$start.', End Date : '.$end.']';
		$programs = DB::table('group_programs')->whereIn('group_id', function($query) use ($class){
			$query->select('group_id')->from('class_student_groups')->where('class_id',$class);
		});

		if ($programs->first()){
			$pslot = $slot;
			if($require>1){
				for ($a=0;$a<$require;$a++){
					$pslot = $slot + $a;
					$exist = DB::table('slots')->where('id','=',$pslot)->first();
					if(!$exist){
						timetableAudit($ttc,11,$remark,'Y');
						return true;
					} else {
						$db = DB::table('timetable_details')->select('id')
						->where('day_id',$day)
						->where('slot_id',$pslot)
						->whereIn('group_id', function($query) use ($programs){
							$query->select('class_id')->from('class_student_groups')->whereIn('group_id',function($query)use($programs){
								$query->select('group_id')->from('group_programs')->whereIn('program_id',$programs->pluck('program_id'));
							});
						})->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))->first();

						if ($db){
							timetableAudit($ttc,11,$remark,'Y');
							return true;
						}
					}
				}
			} else {
				$db = DB::table('timetable_details')->select('id')
				->where('day_id',$day)
				->where('slot_id',$slot)
				->whereIn('group_id', function($query) use ($programs){
					$query->select('class_id')->from('class_student_groups')->whereIn('group_id',function($query)use($programs){
						$query->select('group_id')->from('group_programs')->whereIn('program_id',$programs->pluck('program_id'));
					});
				})->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))->first();

				if ($db){
					timetableAudit($ttc,11,$remark,'Y');
					return true;
				}
			}
		}

		timetableAudit($ttc,11,$remark,'N');
		return false;
	}

	function recessTime($ttc,$day,$starts,$ends,$id,$require,$slot,$subject){
		static $overRecessCache = array();
		$remark = 'Checking slot for [Day : '.getDayName($day).', Start Date : '.$starts.', Date End : '.$ends.', ID : '.$id.']';
		if (!array_key_exists($subject,$overRecessCache)){
			$overRecessCache[$subject] = DB::table('subject')->where('id','=',$subject)->where('over_recess_hour','=','Y')->first();
		}
		$overrecess = $overRecessCache[$subject];

		if($overrecess){
			timetableAudit($ttc,5,$remark,'N');
			return false;
		}


		$pslot = $slot;
		if($require>1){
			for ($a=0;$a<$require;$a++){
				$pslot = $slot + $a;
				$exist = DB::table('slots')->where('id','=',$pslot)->first();
				if(!$exist){
					timetableAudit($ttc,5,$remark,'Y');
					return true;
				} else {
					$start1 = Carbon::createFromFormat('H:i:s',$exist->start_time)->addMinutes(1);
					$start = $start1->format('H:i:s');
					$end1 = Carbon::createFromFormat('H:i:s',$exist->end_time);
					$end = $end1->format('H:i:s');
					$result = checkRecess($day,$start,$end,$id);
					$parameter = " -- Start Time : ".$start."  -- End Time : ".$end." ";
					$remark = $remark." ".$parameter;

					if($result){
						timetableAudit($ttc,5,$remark,'Y');
						return true;
					}
				}
			}
		} else {
			$start1 = Carbon::createFromFormat('H:i:s',$starts)->addMinutes(1);
			$start = $start1->format('H:i:s');
			$end1 = Carbon::createFromFormat('H:i:s',$ends);
			$end = $end1->format('H:i:s');
			$result = checkRecess($day,$start,$end,$id);
			$parameter = " -- Start Time : ".$start."  -- End Time : ".$end." ";
			$remark = $remark." ".$parameter;

			if($result){
				timetableAudit($ttc,5,$remark,'Y');
				return true;
			}
		}

		timetableAudit($ttc,5,$remark,'N');
		return false;
	}

	function date_range($first, $last, $step = '+1 day', $output_format = 'd/m/Y' ) {

	    $dates = array();
	    $current = strtotime($first);
	    $last = strtotime($last);

	    while( $current <= $last ) {

	        $dates[] = date($output_format, $current);
	        $current = strtotime($step, $current);
	    }

	    return $dates;
	}

	function getDatesFromRange($start, $end, $format = 'Y-m-d') {
	    $array = array();
	    $interval = new DateInterval('P1D');

	    $realEnd = new DateTime($end);
	    $realEnd->add($interval);

	    $period = new DatePeriod(new DateTime($start), $interval, $realEnd);

	    foreach($period as $date) {
	        $array[] = $date->format($format);
	    }

	    return $array;
	}

	function canonicalTimetableSlots($slotIds){
		$slotRows = DB::table('slots')->whereIn('id',$slotIds)->orderBy('time_slot_id','ASC')->orderBy('id','ASC')->get();
		$slots = collect();
		$slotIdMap = [];
		$canonicalByTime = [];

		foreach ($slotRows as $slot){
			$key = substr($slot->start_time,0,5).'|'.substr($slot->end_time,0,5);
			if (!isset($canonicalByTime[$key])){
				$canonicalByTime[$key] = $slot->id;
				$slots->push($slot);
			}
			$slotIdMap[$slot->id] = $canonicalByTime[$key];
		}

		$slots = $slots->sortBy(function($slot){
			return $slot->start_time.'|'.$slot->end_time;
		})->values();

		return [$slots,$slotIdMap];
	}

	function slotEmpty($slotDate,$day_id,$slotID){
		$result = DB::table('examination_details')->where('slot_date','=',$slotDate)->where('day_id','=',$day_id)->where('slot_id','=',$slotID)->first();
		return $result;
	}

	function checkStudentExamClash($slotDate,$day_id,$slotID,$subject){
		$existingSubjects = DB::table('examination_details')
			->where('slot_date','=',$slotDate)
			->where('day_id','=',$day_id)
			->where('slot_id','=',$slotID)
			->pluck('subject_id');

		if ($existingSubjects->isEmpty()){
			return false;
		}

		$studentIds = DB::table('student_subjects')->where('subject_id','=',$subject)->pluck('student_id');

		if ($studentIds->isEmpty()){
			return false;
		}

		return DB::table('student_subjects')
			->whereIn('subject_id',$existingSubjects)
			->whereIn('student_id',$studentIds)
			->exists();
	}

	function checkRecess($day,$start,$end,$id){
		static $cache = array();
		$key = $id.'|'.$day.'|'.$start.'|'.$end;
		if (array_key_exists($key,$cache)){
			return $cache[$key];
		}
		if (!isset($cache['_rows_'.$id])){
			$cache['_rows_'.$id] = DB::table('timeslot_recess')->where('timeslot_id','=',$id)->get();
		}
		$result = null;
		foreach ($cache['_rows_'.$id] as $row){
			if (intval($row->day_id)!=intval($day)){
				continue;
			}
			if (($row->start_time < $start && $row->end_time > $start) || ($row->start_time < $end && $row->end_time > $end)){
				$result = $row;
				break;
			}
		}
		$cache[$key] = $result;
		return $result;
	}

	function combineSubject($ttc,$day,$slot,$cSubject,$id,$start,$end,$require){
		$conflict = 'N';
		$remark = 'Checking slot for [Day : '.getdayName($day).', Slot : '.getSlotName($slot).', Subject : '.getSubjectName($cSubject).', ID : '.$id.', Start Date : '.$start.', End Date : '.$end.']';
		if ($cSubject==null){
			timetableAudit($ttc,6,$remark,$conflict);
			return false;
		}

		$arrSlot = array();
		$cslot = '';


		$arr = explode(',',$cSubject);
		$status = 0;
		$result = false;
		$reason = null;

		for ($b=0;$b<sizeof($arr);$b++){
			$gid = intval($arr[$b]);
			$sg = DB::table('subject_student_groups')->where('id','=',$arr[$b])->first();

			if($require>1){
				for ($a=0;$a<$require;$a++){
					$pslot = $slot + $a;
					$exist = DB::table('slots')->where('id','=',$pslot)->first();
					if(!$exist){
						timetableAudit($ttc,6,$remark,'Y');
						return true;
					} else {
						$existD = DB::table('timetable_details')->where([
							['day_id','=',$day],
							['subject_id','=',$sg->subject_id],
							['group_id','=',$sg->group_id],
							['slot_id','=',$pslot]
						])->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
						  ->first();

						if ($existD) {
							$conflict = 'Y';
							$result = true;
							$status = 1;
							$reason = 'Conflict';
						} else {
							$status = 0;
							$reason = null;
						}
					}

					DB::table('timetable_constraint_subject_groups')->insertGetId(
						[
						 'timetable_courses_id'=>intval($id),
						 'group_id'=>intval($gid),
						 'day_id'=>$day,
						 'slot_id'=>$pslot,
						 'status'=>intval($status),
						 'reason'=>$reason." Slot Check : ".$pslot." Group Id : ".$sg->group_id." Subject ID : ".$sg->subject_id,
						 'created_at'=>Carbon::now()->format('Y-m-d H:i:s'),
						 'updated_at'=>Carbon::now()->format('Y-m-d H:i:s')
						]
					);
				}
			} else {
				$existD = DB::table('timetable_details')->where([
							['day_id','=',$day],
							['subject_id','=',$sg->subject_id],
							['group_id','=',$sg->group_id],
							['slot_id','=',$slot]
						])->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
						  ->first();

				if ($existD) {
					$conflict = 'Y';
					$result = true;
					$status = 1;
					$reason = 'Conflict';
				} else {
					$status = 0;
					$reason = null;
				}

				DB::table('timetable_constraint_subject_groups')->insertGetId(
					[
					 'timetable_courses_id'=>intval($id),
					 'group_id'=>intval($gid),
					 'day_id'=>$day,
					 'slot_id'=>$slot,
					 'status'=>intval($status),
					 'reason'=>$reason." Slot Check : ".$slot." Group Id : ".$sg->group_id." Subject ID : ".$sg->subject_id,
					 'created_at'=>Carbon::now()->format('Y-m-d H:i:s'),
					 'updated_at'=>Carbon::now()->format('Y-m-d H:i:s')
					]
				);
			}
		}

		timetableAudit($ttc,6,$remark,$conflict);
		return $result;
	}

	function isWeekend($ttc,$day,$timeslot){
		static $cache = array();
		$remark = 'Checking slot for [Day : '.getdayName($day).', timeslot : '.$timeslot.']';
		$key = $day.'|'.$timeslot;
		if (!array_key_exists($key,$cache)){
			$cache[$key] = DB::table('timeslot_weekends')->where([
						['weekend_id','=',$day],
						['timeslot_id','=',$timeslot],
					  ])->first();
		}
		$result = $cache[$key];
		if($result){
			timetableAudit($ttc,3,$remark,'Y');
			return true;
		} else {
			timetableAudit($ttc,3,$remark,'N');
			return false;
		}
	}

	function isExceedLectureHour($ttc,$lecturer,$day,$duration,$frequency,$htype,$hc,$start,$end){
		$remark = 'Checking slot for [Day : '.getdayName($day).', Lecturer : '.getLecturerName($lecturer).', Duration : '.$duration.', Frequency : '.$frequency.', MaxHour : '.$hc.']';
		$function = 1;
		if ($hc==null){
			return false;
		}

		if ($htype=='max_hour_week'){
			$function = 1;
			$ttcd = DB::table('timetable_details')
			->selectRaw('distinct day_id, room_id, slot_id')
			->where('lecturer_id','=',$lecturer)
			->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
			->get();
		} else {
			$function = 2;
			$ttcd = DB::table('timetable_details')
			->selectRaw('distinct day_id, room_id, slot_id')
			->where([
				['lecturer_id','=',$lecturer],
				['day_id','=',$day]
			])
			->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
			->get();
		}

		if (count($ttcd)==0){
			$remark .= '. No information.';
			timetableAudit($ttc,$function,$remark,'N');
			return false;
		}

		$total = (intval(count($ttcd))*intval($duration)) + (intval($frequency)*intval($duration));
		$tmd = intval($hc)*60;

		$remark .= ' Total time already '.$total.' minutes while max hours is '.$tmd.' hours';
		if (intval($total)>intval($tmd)){
			timetableAudit($ttc,$function,$remark,'Y');
			return true;
		} else {
			timetableAudit($ttc,$function,$remark,'N');
			return false;
		}
	}

	function isbacktobackstudentgroupnotsamezone($ttc,$group,$day,$slot,$building,$start,$end){
		$remark = 'Checking for slot for [Day : '.getdayName($day).', Class : '.getClassName($group).', Slot : '.getSlotName($slot).', Building : '.getBuildingName($building).']';
		$slotBefore = $slot-1;
		$slotAfter = $slot+1;

		$studentGroup = DB::table('class_student_groups')->where('class_id',$group)->select('group_id');
		$studentClass = DB::table('class_student_groups')->whereIn('group_id',$studentGroup)->select('class_id');

		$classes = DB::table('timetable_details')->select('room_id')->whereIn('group_id',$studentClass)->where('day_id',$day)->wherein('slot_id',[$slotBefore,$slotAfter])->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))->get();
		
		$zones = DB::table('zone_buildings')->select('buildingzone_id')->where('building_id',$building)->get();

		foreach ($classes as $class){
			if (isRoomSameZoneBuilding($zones, $class->room_id)==false){
				timetableAudit($ttc,15,$remark,'Y');
				return true;
			}
		}

		timetableAudit($ttc,15,$remark,'N');
		return false;
	}

	function isbacktobacklecturernotsamezone($ttc,$lecturer,$day,$slot,$building,$start,$end){
		$remark = 'Checking for slot for [Day : '.getdayName($day).', Lecturer : '.getLecturerName($lecturer).', Slot : '.getSlotName($slot).', Building : '.getBuildingName($building).']';
		$slotBefore = $slot-1;
		$slotAfter = $slot+1;

		$classes = DB::table('timetable_details')->select('room_id')->where([
			['lecturer_id','=',$lecturer],
			['day_id','=',$day]
		])->wherein('slot_id',[$slotBefore,$slotAfter])
		->whereBetween('slot_date',array(new Carbon($start), new Carbon($end)))
		->get();

		$zones = DB::table('zone_buildings')->select('buildingzone_id')->where('building_id',$building)->get();

		foreach ($classes as $class){
			if (isRoomSameZoneBuilding($zones, $class->room_id)==false){
				timetableAudit($ttc,14,$remark,'Y');
				return true;
			}
		}

		timetableAudit($ttc,14,$remark,'N');
		return false;
	}

	function isRoomSameZoneBuilding($zones, $room){
		static $roomBuilding = array();
		static $buildingZones = array();
		if (!array_key_exists($room,$roomBuilding)){
			$building = DB::table('room')->select('building_id')->where('id',$room)->first();
			$roomBuilding[$room] = $building? $building->building_id : null;
		}
		$buildingId = $roomBuilding[$room];
		if ($buildingId===null){
			return false;
		}
		if (!array_key_exists($buildingId,$buildingZones)){
			$buildingZones[$buildingId] = DB::table('zone_buildings')->where('building_id',$buildingId)->pluck('buildingzone_id')->all();
		}
		foreach ($zones as $zone){
			if (in_array($zone->buildingzone_id,$buildingZones[$buildingId])){
				return true;
			}
		}
		return false;
	}

	function isbacktoback($ttc,$lecturer,$day,$slot,$btb,$require){
		$remark = 'Checking for slot for [Day : '.getdayName($day).', Lecturer : '.getLecturerName($lecturer).', Slot : '.getSlotName($slot).']';
		if($btb=='Y'){
			timetableAudit($ttc,7,$remark,'N');
			return false;
		}

		$req = max(1,intval($require));
		$candidates = array();
		for ($a=0;$a<$req;$a++){
			$candidates[] = intval($slot) + $a - 1;
			$candidates[] = intval($slot) + $a + 1;
		}
		$candidates = array_values(array_unique($candidates));

		$exist = DB::table('timetable_details')->where([
			['lecturer_id','=',$lecturer],
			['day_id','=',$day]
		])->whereIn('slot_id',$candidates)->exists();

		if ($exist){
			timetableAudit($ttc,7,$remark,'Y');
			return true;
		}

		if ($req>1){
			$needSlots = array();
			for ($a=1;$a<$req;$a++){
				$needSlots[] = intval($slot) + $a;
			}
			$slotCount = DB::table('slots')->whereIn('id',$needSlots)->count();
			if ($slotCount < count($needSlots)){
				timetableAudit($ttc,7,$remark,'Y');
				return true;
			}
		}

		timetableAudit($ttc,7,$remark,'N');
		return false;
	}

	function timetableAudit($tableCourseID,$validation,$remark,$conflict){
		if (!isset($GLOBALS['ttAuditBuffer'])){
			$GLOBALS['ttAuditBuffer'] = array();
			$GLOBALS['ttAuditNow'] = Carbon::now()->format('Y-m-d H:i:s');
		}
		$GLOBALS['ttAuditBuffer'][] = array(
			'timetable_courses_id'=>$tableCourseID,
			'validation_types_id'=>$validation,
			'remark'=>$remark,
			'isConflict'=>$conflict,
			'created_at'=>$GLOBALS['ttAuditNow'],
			'updated_at'=>$GLOBALS['ttAuditNow']
		);
		if (count($GLOBALS['ttAuditBuffer']) >= 500){
			flushTimetableAudits();
		}
	}

	function flushTimetableAudits(){
		if (!empty($GLOBALS['ttAuditBuffer'])){
			DB::table('timetable_audits')->insert($GLOBALS['ttAuditBuffer']);
			$GLOBALS['ttAuditBuffer'] = array();
		}
	}

	function isLecturerBlockSlot($ttc,$lecturer,$day,$slot,$require){
		static $lbsCache = array();
		static $slotCache = array();
		if (!array_key_exists($lecturer,$lbsCache)){
			$lbsCache[$lecturer] = DB::table('lecturer_configs')->join('lecturer_block_slots','lecturer_block_slots.lecturer_configs_id','=','lecturer_configs.lecturer_configs_id')->where('lecturer_configs.lecturer_id','=',$lecturer)->get();
		}
		$lbs = $lbsCache[$lecturer];
		if (count($lbs)==0){
			return false;
		}

		if (!array_key_exists($slot,$slotCache)){
			$slotCache[$slot] = DB::table('slots')->where('id','=',$slot)->first();
		}
		$tslot = $slotCache[$slot];
		$start = $tslot->start_time;
		$end = $tslot->end_time;
		if($require>1){
			$pslot = $slot + (intval($require)-1);
			if (!array_key_exists($pslot,$slotCache)){
				$slotCache[$pslot] = DB::table('slots')->where('id','=',$pslot)->first();
			}
			$tslot = $slotCache[$pslot];
			if($tslot){
				$end = $tslot->end_time;
			}
		}

		if ($lbs){
			foreach ($lbs as $lb){
				if (intval($lb->day_id)!=intval($day)){
					continue;
				}
				if ($lb->allday=='Y'){
					return true;
				}
				$startT = Carbon::createFromFormat('H:i:s',$start);
				$endT = Carbon::createFromFormat('H:i:s',$end);
				if ($lb->start_time!=null && $lb->end_time!=null){
					$startD = Carbon::createFromFormat('H:i:s',$lb->start_time);
					$endD = Carbon::createFromFormat('H:i:s',$lb->end_time);

					if ($startT->gt($startD) && $startT->lt($endD)){
						return true;
					}

					if ($endT->gt($startD) && $endT->lt($endD)){
						return true;
					}

					if ($startT->eq($startD) || $startT->eq($endD) || $endT->eq($startD) || $endT->eq($endD)){
						return true;
					}

					if ($startD->gt($startT) && $startD->lt($endT)){
						return true;
					}

					if ($endD->gt($startT) && $endD->lt($endT)){
						return true;
					}
				}
			}
		} else {
			return false;
		}
		return false;
	}

	function checkClassActivity($ttc,$day,$subject,$group){
		$remark = 'Checking slot for [Day : '.getdayName($day).', Subject : '.getSubjectName($subject).', Group : '.getClassName($group).']';
		$studentGroups = DB::table('class_student_groups')->where('class_id',$group);

		$result = DB::table('timetable_details')->select('id')
				->where([
					['day_id','=',$day],
					['subject_id','=',$subject],
				])
				->whereIn('group_id', function($query) use ($studentGroups){
					$query->select('class_id')->from('class_student_groups')->whereIn('group_id',$studentGroups->pluck('group_id'));
				})->first();

		if($result){
			timetableAudit($ttc,13,$remark,'Y');
			return true;
		} else {
			timetableAudit($ttc,13,$remark,'N');
			return false;
		}
    }

    function auditTrail($action,$module,$component,$id,$name,$user_id){
        $audittrail = new AuditTrail();
        $audittrail->audit_trail_id = generateId('AT','audit_trails','audit_trail_id');
        $audittrail->audit_trail_module = $module;
        $audittrail->audit_trail_component = $component;
        $audittrail->audit_trail_action = $action;
        $audittrail->audit_trail_data_id = $id;
        $audittrail->audit_trail_data_name = $name;
        $audittrail->audit_trail_desc = $action.' row '.$name.' with id '.$id.' on '.$component.' ('.$module.')';
        $audittrail->users_id = $user_id;
        $audittrail->save();
	}
	
	function getDayName($dayID){
		static $cache = array();
		if (!array_key_exists($dayID,$cache)){
			$result = DB::table('calendar_day')->where('id',$dayID)->first();
			$cache[$dayID] = $result? $result->name : $dayID;
		}
		return $cache[$dayID];
	}

	function getSlotName($slotID){
		static $cache = array();
		if (!array_key_exists($slotID,$cache)){
			$result = DB::table('slots')->where('id',$slotID)->select('start_time','end_time')->first();
			$cache[$slotID] = $result? $result->start_time.' - '.$result->end_time : $slotID;
		}
		return $cache[$slotID];
	}

	function getLecturerName($userID){
		static $cache = array();
		if (!array_key_exists($userID,$cache)){
			$result = DB::table('users')->where('users_id',$userID)->select('name')->first();
			$cache[$userID] = $result? $result->name : $userID;
		}
		return $cache[$userID];
	}

	function getSubjectName($subjectID){
		static $cache = array();
		if (!array_key_exists($subjectID,$cache)){
			$result = DB::table('subject')->where('id',$subjectID)->select('subject_name','subject_code')->first();
			$cache[$subjectID] = $result? $result->subject_name.' ('.$result->subject_code.')' : $subjectID;
		}
		return $cache[$subjectID];
	}

	function getGroupName($groupID){
		static $cache = array();
		if (!array_key_exists($groupID,$cache)){
			$result = DB::table('group')->where('id',$groupID)->select('group_name')->first();
			$cache[$groupID] = $result? $result->group_name : $groupID;
		}
		return $cache[$groupID];
	}

	function getActivityName($activityID){
		static $cache = array();
		if (!array_key_exists($activityID,$cache)){
			$result = DB::table('class_activities')->where('id',$activityID)->select('name')->first();
			$cache[$activityID] = $result? $result->name : $activityID;
		}
		return $cache[$activityID];
	}

	function getClassName($classID){
		static $cache = array();
		if (!array_key_exists($classID,$cache)){
			$result = DB::table('classes')->where('id',$classID)->select('classes_name','classes_code')->first();
			$cache[$classID] = $result? $result->classes_name.' ('.$result->classes_code.')' : $classID;
		}
		return $cache[$classID];
	}

	function getRoomName($roomID){
		static $cache = array();
		if (!array_key_exists($roomID,$cache)){
			$result = DB::table('room')->where('id',$roomID)->select('name','code')->first();
			$cache[$roomID] = $result? $result->name.' ('.$result->code.')' : $roomID;
		}
		return $cache[$roomID];
	}

	function getBuildingName($buildingID){
		static $cache = array();
		if (!array_key_exists($buildingID,$cache)){
			$result = DB::table('building')->where('id',$buildingID)->select('name','code')->first();
			$cache[$buildingID] = $result? $result->name.' ('.$result->code.')' : $buildingID;
		}
		return $cache[$buildingID];
	}

	function getStartAndEndDate($week, $year) {
		$dto = new DateTime();
		$dto->setISODate($year, $week);
		$ret['week_start'] = $dto->format('Y-m-d');
		$dto->modify('+6 days');
		$ret['week_end'] = $dto->format('Y-m-d');
		return $ret;
	}

?>
