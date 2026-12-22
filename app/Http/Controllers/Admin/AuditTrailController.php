<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\AuditTrail;
use App\User;

class AuditTrailController extends Controller
{
    public function index(Request $request)
    {
        $modulelists = AuditTrail::select('audit_trail_module')->groupBy('audit_trail_module')->get()->pluck('audit_trail_module');
        $componentlists = AuditTrail::select('audit_trail_component')->groupBy('audit_trail_component')->get()->pluck('audit_trail_component');
        $actionlists = AuditTrail::select('audit_trail_action')->groupBy('audit_trail_action')->get()->pluck('audit_trail_action');
        $model = 'audittrail';
        return view('audittrail.listAuditTrail',compact('modulelists','componentlists','actionlists'));
    }

    public function listAuditTrail(Request $request){

        $columnIndex = $_POST['order'][0]['column'];
        $columnName = $_POST['columns'][$columnIndex]['data'];
        $columnSortOrder = $_POST['order'][0]['dir'];

        $db = AuditTrail::where('audit_trail_id',null);
        if($request->search == 1){
            $db = AuditTrail::with('user')
            ->when($request->module, function ($query) use ($request){
                return $query->where('audit_trail_module', 'LIKE', '%'.$request->module.'%');
            })->when($request->component, function ($query) use ($request){
                return $query->where('audit_trail_component', 'LIKE', '%'.$request->component.'%');
            })->when($request->action, function ($query) use ($request){
                return $query->where('audit_trail_action', 'LIKE', '%'.$request->action.'%');
            })->when($request->description, function ($query) use ($request){
                return $query->where('audit_trail_desc', 'LIKE', '%'.$request->description.'%');
            })->when($request->actionat, function ($query) use ($request){
                return $query->whereDate('created_at',date('Y-m-d',strtotime(str_replace('/','-',$request->actionat))));
            })->when($request->actionby, function ($query) use ($request){
                return $query->whereHas('user', function ($query) use ($request){
                    return $query->where('name', 'LIKE', '%'.$request->actionby.'%')->orWhere('username', 'LIKE', '%'.$request->actionby.'%');
                });
            });
        }

        $total = $db->count();
        $data = $db->offset($this->datatableStart($request))->limit($this->datatableLength($request))->orderby($columnName,$columnSortOrder)->get();
        return response()->json([
            'data' => $data,
            'recordsTotal' =>  $total,
            'recordsFiltered' => $total,
            'draw' => $request->draw
        ]);
    }
}
