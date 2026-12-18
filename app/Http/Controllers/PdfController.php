<?php

namespace App\Http\Controllers;
use PDF;
use Illuminate\Http\Request;

class PdfController extends Controller
{
	function index(){
		$datas = getCalendarHoliday(2018);
		$pdf = PDF::loadView('calendarExport',compact('datas'));
		return $pdf->download('CalendarHoliday.pdf');
	}

}
