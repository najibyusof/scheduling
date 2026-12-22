<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Model\Building;
use App\Model\Campus;
use App\Model\Department;
use App\Model\Level;
use App\Model\Zone;
use App\Model\RoomType;
use App\Model\Suitability;
use App\Model\TimeSlot;
use App\Model\Slot;
use App\Model\ConstraintType;
use App\Model\ClassActivity;
use App\Model\TeachingLearning;
use App\Model\Status;
use App\Domain;
use App\Model\Faculty;
use App\Model\ActivityType;
use App\Model\Holiday;
use App\Model\EventOwner;
use App\Model\StudyMode;
use App\Model\ApprovalRole;
use App\Model\AbsentReason;
use App\Model\Batch;
use App\Model\Educator;
use App\Model\StudentSubject;
use App\Model\StudyPlan;
use App\Model\CalendarHoliday;
use App\Model\Year;
use App\Model\AcademicSession;
use App\Model\AcademicSessionGroup;
use App\Model\AcademicCalendarActivity;
use App\Model\AcademicCalendar;
use Carbon\Carbon;
use App\Model\ExamTimeSlot;
use App\Model\Examination;
use Spatie\Permission\Models\Role;
use App\Support\RbacAccess;

class DatatableController extends Controller
{
    public function data(Request $request, $module)
    {
        $configs = $this->configs();
        abort_unless(isset($configs[$module]), 404);
        $cfg = $configs[$module];

        $query = $cfg['query']($request);

        $orderMap = $cfg['order'];
        if (is_callable($orderMap)) {
            $orderMap = $orderMap();
        }
        $columnIndex = (int) $request->input('order.0.column', -1);
        $dir = strtolower((string) $request->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        if (isset($orderMap[$columnIndex])) {
            $order = $orderMap[$columnIndex];
            if (is_callable($order)) {
                $order($query, $dir);
            } else {
                $query->orderBy($order, $dir);
            }
        }

        $total = (clone $query)->count();

        $search = trim((string) $request->input('search.value', ''));
        if ($search !== '' && !empty($cfg['search'])) {
            $searchFn = $cfg['search'];
            $query->where(function ($sub) use ($searchFn, $search) {
                $searchFn($sub, $search);
            });
        }

        $filtered = (clone $query)->count();
        $rows = $query->offset($this->datatableStart($request))
            ->limit($this->datatableLength($request))
            ->get();

        $format = $cfg['format'];
        $data = $rows->map(function ($row) use ($format) {
            return array_values(array_map(function ($cell) {
                return is_null($cell) ? '' : (string) $cell;
            }, $format($row)));
        })->values();

        return response()->json([
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    private function can($action, $model)
    {
        $user = Auth::user();
        if (!$user || !$user->rolesession) {
            return false;
        }
        try {
            return $user->rolesession->hasPermissionTo($action . '-' . $model);
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function decodeId($value)
    {
        try {
            return $value ? decrypt($value) : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    private function statusCell($row)
    {
        $id = e(encrypt($row->id));
        $checked = $row->isActive == 'Y' ? 'checked' : '';
        $text = $row->isActive == 'Y' ? 'Active' : 'Inactive';
        return '<label class="hope-status-switch"><input type="checkbox" id="active_status" class="active-status" data-key="' . $id . '" name="active_status" ' . $checked . '><span>' . $text . '</span></label>';
    }

    private function configs()
    {
        $configs = [];

        $configs['building'] = [
            'query' => function (Request $request) {
                return Building::with('campus', 'zone')
                    ->whereHas('campus', function ($q) {
                        $q->where('id', Auth::user()->campussession->id);
                    });
            },
            'search' => function ($q, $s) {
                $like = '%' . $s . '%';
                $q->where('code', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhereHas('campus', function ($c) use ($like) {
                        $c->where('code', 'like', $like)->orWhere('name', 'like', $like);
                    })
                    ->orWhereHas('zone', function ($z) use ($like) {
                        $z->where('code', 'like', $like)->orWhere('name', 'like', $like);
                    });
            },
            'order' => [
                0 => function ($q, $d) {
                    $q->orderByRaw('(SELECT code FROM campus WHERE campus.id = building.campus_id) ' . $d);
                },
                1 => function ($q, $d) {
                    $q->orderByRaw('(SELECT code FROM zone WHERE zone.id = building.zone_id) ' . $d);
                },
                2 => 'code',
                3 => 'name',
                4 => 'description',
                5 => 'isActive',
            ],
            'format' => function ($row) {
                $model = 'building';
                $id = e(encrypt($row->id));
                $cells = [
                    e((optional($row->campus)->code ?? '') . ' - ' . (optional($row->campus)->name ?? '')),
                    e((optional($row->zone)->code ?? '') . ' - ' . (optional($row->zone)->name ?? '')),
                    e($row->code),
                    e($row->name),
                    e($row->description),
                ];
                if ($this->can('update', $model)) {
                    $cells[] = $this->statusCell($row);
                }
                $actions = '<div class="hope-row-actions">';
                if ($this->can('update', $model)) {
                    $actions .= '<a href="' . e(route('building.edit', encrypt($row->id))) . '" class="btn btn-default btn-fill"><span class="btn-label"><i class="ti-pencil"></i>Edit</span></a>';
                }
                if ($this->can('delete', $model)) {
                    $actions .= '<button class="btn btn-danger btn-fill deleteBuilding" data-id="' . $id . '" type="button"><span class="btn-label"><i class="ti-trash"></i>Delete</span></button>';
                }
                $actions .= '</div>';
                $cells[] = $actions;
                return $cells;
            },
        ];

        $configs['campus'] = [
            'query' => function (Request $request) {
                $q = Campus::with('state')->orderBy('code');
                if (!(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2)) {
                    $q->where('id', Auth::user()->campussession->id);
                }
                return $q;
            },
            'search' => function ($q, $s) {
                $like = '%' . $s . '%';
                $q->where('code', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhereHas('state', function ($st) use ($like) {
                        $st->where('state_name', 'like', $like);
                    });
            },
            'order' => [
                0 => function ($q, $d) {
                    $q->orderByRaw('(SELECT state_name FROM state WHERE state.id = campus.state_id) ' . $d);
                },
                1 => 'code',
                2 => 'name',
                3 => 'description',
                4 => 'isActive',
            ],
            'format' => function ($row) {
                $model = 'campus';
                $id = e(encrypt($row->id));
                $cells = [
                    e(optional($row->state)->state_name),
                    e($row->code),
                    e($row->name),
                    e($row->description),
                ];
                if ($this->can('update', $model)) {
                    $cells[] = $this->statusCell($row);
                }
                $actions = '<div class="hope-row-actions">';
                if ($this->can('update', $model)) {
                    $actions .= '<a href="' . e(route('campus.edit', encrypt($row->id))) . '" class="btn btn-default btn-fill"><span class="btn-label"><i class="ti-pencil"></i>Edit</span></a>';
                }
                if ($this->can('delete', $model)) {
                    $actions .= '<button class="btn btn-danger btn-fill deleteCampus" data-id="' . $id . '" type="button"><span class="btn-label"><i class="ti-trash"></i>Delete</span></button>';
                }
                $actions .= '</div>';
                $cells[] = $actions;
                return $cells;
            },
        ];

        $configs['department'] = [
            'query' => function (Request $request) {
                $q = Zone::with('zonecampus.campus');
                $q->when($request->campusname, function ($query) use ($request) {
                    return $query->whereHas('zonecampus.campus', function ($que) use ($request) {
                        return $que->where('name', 'LIKE', '%' . $request->campusname . '%');
                    });
                })->when($request->departmentcode, function ($query) use ($request) {
                    return $query->where('code', $request->departmentcode);
                })->when($request->departmentname, function ($query) use ($request) {
                    return $query->where('name', $request->departmentname);
                })->when($request->departmentdescription, function ($query) use ($request) {
                    return $query->where('description', $request->departmentdescription);
                })->when($request->status, function ($query) use ($request) {
                    return $query->where('isActive', $request->status);
                });
                return $q;
            },
            'search' => function ($q, $s) {
                $like = '%' . $s . '%';
                $q->where('code', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhereHas('zonecampus.campus', function ($c) use ($like) {
                        $c->where('name', 'like', $like)->orWhere('code', 'like', $like);
                    });
            },
            'order' => [
                0 => function ($q, $d) {
                    $q->orderByRaw('COALESCE((SELECT c.name FROM zone_campuses zc JOIN campus c ON c.id = zc.campus_id WHERE zc.zone_id = zone.id ORDER BY c.name LIMIT 1), \'\') ' . $d);
                },
                1 => 'code',
                2 => 'name',
                3 => 'description',
                4 => 'isActive',
            ],
            'format' => function ($row) {
                $id = e(encrypt($row->id));
                $actions = '<div class="hope-row-actions">';
                $actions .= '<a href="' . e(route('department.edit', encrypt($row->id))) . '" class="btn btn-default btn-fill"><span class="btn-label"><i class="ti-pencil"></i>Edit</span></a>';
                $actions .= '<button class="btn btn-danger btn-fill deleteDepartment" data-id="' . $id . '" type="button"><span class="btn-label"><i class="ti-trash"></i>Delete</span></button>';
                $actions .= '</div>';
                $campusNames = $row->zonecampus->map(function ($zc) {
                    $campus = optional($zc->campus);
                    if (!$campus) {
                        return null;
                    }
                    return $campus->code ? $campus->code . ' - ' . $campus->name : $campus->name;
                })->filter()->unique()->implode(', ');
                return [
                    e($campusNames !== '' ? $campusNames : '-'),
                    e($row->code),
                    e($row->name),
                    e($row->description),
                    $this->statusCell($row),
                    $actions,
                ];
            },
        ];

        $configs['level'] = [
            'query' => function (Request $request) {
                return Level::with('building.campus', 'building.zone')
                    ->whereHas('building', function ($q) {
                        $q->whereHas('campus', function ($c) {
                            $c->where('id', Auth::user()->campussession->id);
                        });
                    });
            },
            'search' => function ($q, $s) {
                $like = '%' . $s . '%';
                $q->where('code', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhereHas('building', function ($b) use ($like) {
                        $b->where('name', 'like', $like);
                    });
            },
            'order' => [
                2 => function ($q, $d) {
                    $q->orderByRaw('(SELECT name FROM building WHERE building.id = level.building_id) ' . $d);
                },
                3 => 'code',
                4 => 'name',
                5 => 'description',
                6 => 'isActive',
            ],
            'format' => function ($row) {
                $model = 'level';
                $id = e(encrypt($row->id));
                $building = $row->building;
                $cells = [
                    e((optional(optional($building)->campus)->code ?? '') . ' - ' . (optional(optional($building)->campus)->name ?? '')),
                    e((optional(optional($building)->zone)->code ?? '') . ' - ' . (optional(optional($building)->zone)->name ?? '')),
                    e(optional($building)->name),
                    e($row->code),
                    e($row->name),
                    e($row->description),
                ];
                if ($this->can('update', $model)) {
                    $cells[] = $this->statusCell($row);
                }
                $actions = '<div class="hope-row-actions">';
                if ($this->can('update', $model)) {
                    $actions .= '<a href="' . e(route('level.edit', encrypt($row->id))) . '" class="btn btn-default btn-fill"><span class="btn-label"><i class="ti-pencil"></i>Edit</span></a>';
                }
                if ($this->can('delete', $model)) {
                    $actions .= '<button class="btn btn-danger btn-fill deleteLevel" data-id="' . $id . '" type="button"><span class="btn-label"><i class="ti-trash"></i>Delete</span></button>';
                }
                $actions .= '</div>';
                $cells[] = $actions;
                return $cells;
            },
        ];

        $configs['zone'] = [
            'query' => function (Request $request) {
                $q = Zone::query();
                if (Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2) {
                    $q->orderBy('code');
                } else {
                    $userrole = \App\Model\UserRole::where('users_id', Auth::user()->users_id)
                        ->where('campus_id', Auth::user()->campussession->id)
                        ->where('role_id', Auth::user()->rolesession->id)->first();
                    if ($userrole && $userrole->department_id) {
                        $q->where('id', $userrole->department_id);
                    }
                    $q->orderBy('code');
                }
                return $q;
            },
            'search' => function ($q, $s) {
                $like = '%' . $s . '%';
                $q->where('code', 'like', $like)->orWhere('name', 'like', $like)->orWhere('description', 'like', $like);
            },
            'order' => [0 => 'code', 1 => 'name', 2 => 'description', 3 => 'isActive'],
            'format' => function ($row) {
                $model = 'zone';
                $id = e(encrypt($row->id));
                $cells = [e($row->code), e($row->name), e($row->description)];
                if ($this->can('update', $model)) {
                    $cells[] = $this->statusCell($row);
                }
                $actions = '<div class="hope-row-actions">';
                if ($this->can('update', $model)) {
                    $actions .= '<a href="' . e(route('zone.edit', encrypt($row->id))) . '" class="btn btn-default btn-fill"><span class="btn-label"><i class="ti-pencil"></i>Edit</span></a>';
                }
                if ($this->can('delete', $model)) {
                    $actions .= '<button class="btn btn-danger btn-fill deleteZone" data-id="' . $id . '" type="button"><span class="btn-label"><i class="ti-trash"></i>Delete</span></button>';
                }
                $actions .= '</div>';
                $cells[] = $actions;
                return $cells;
            },
        ];

        $configs['roomtype'] = [
            'query' => function (Request $request) {
                return RoomType::query()->when($request->room_type, function ($q) use ($request) {
                    return $q->where('id', $request->room_type);
                });
            },
            'search' => function ($q, $s) {
                $like = '%' . $s . '%';
                $q->where('room_type_name', 'like', $like)->orWhere('room_type_description', 'like', $like);
            },
            'order' => [0 => 'room_type_name', 1 => 'isActive'],
            'format' => function ($row) {
                $model = 'roomtype';
                $id = e(encrypt($row->id));
                $cells = [e($row->room_type_name)];
                if ($this->can('update', $model)) {
                    $cells[] = $this->statusCell($row);
                }
                $actions = '<div class="hope-row-actions">';
                if ($this->can('update', $model)) {
                    $actions .= '<a href="' . e(route('roomtype.edit', encrypt($row->id))) . '" class="btn btn-default btn-fill"><span class="btn-label"><i class="ti-pencil"></i>Edit</span></a>';
                }
                if ($this->can('delete', $model)) {
                    $actions .= '<button class="btn btn-danger btn-fill deleteRoomType" data-id="' . $id . '" type="button"><span class="btn-label"><i class="ti-trash"></i>Delete</span></button>';
                }
                $actions .= '</div>';
                $cells[] = $actions;
                return $cells;
            },
        ];

        $configs['suitability'] = [
            'query' => function (Request $request) { return Suitability::query(); },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('name','like',$like)->orWhere('description','like',$like); },
            'order' => [0 => 'name', 1 => 'description', 2 => 'isActive'],
            'format' => function ($row) {
                $model='suitability'; $id=e(encrypt($row->id));
                $cells=[e($row->name), e($row->description)];
                if ($this->can('update',$model)) { $cells[]=$this->statusCell($row); }
                $a='<div class="hope-row-actions">';
                if ($this->can('update',$model)) { $a.='<a href="'.e(route('suitability.edit',encrypt($row->id))).'" class="btn btn-default btn-fill"><span class="btn-label"><i class="ti-pencil"></i>Edit</span></a>'; }
                if ($this->can('delete',$model)) { $a.='<button class="btn btn-danger btn-fill deleteSuitability" data-id="'.$id.'" type="button"><span class="btn-label"><i class="ti-trash"></i>Delete</span></button>'; }
                $cells[]=$a.'</div>'; return $cells;
            },
        ];

        $configs['timeslot'] = [
            'query' => function (Request $request) {
                $q = TimeSlot::with('studymode','campus');
                $role = Auth::user()->rolesession->name;
                if (in_array($role, ['AR Campus','AR Faculty','Timetable Committee'])) {
                    $q->where('campus_id', Auth::user()->campussession->id);
                }
                return $q;
            },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('name','like',$like)->orWhere('start_time','like',$like)->orWhere('end_time','like',$like); },
            'order' => [0 => 'name', 3 => 'start_time', 4 => 'end_time', 5 => 'isActive'],
            'format' => function ($row) {
                $model='timeslot'; $id=e(encrypt($row->id));
                $hasSlots = Slot::where('time_slot_id',$row->id)->exists();
                $cells=[e($row->name), e(optional($row->studymode)->study_mode_name), e((optional($row->campus)->code ?? '').' - '.(optional($row->campus)->name ?? '')), e($row->start_time), e($row->end_time)];
                if ($this->can('update',$model)) { $cells[]=$this->statusCell($row); }
                $a='<div class="hope-row-actions">';
                if ($this->can('update',$model)) {
                    if (!$hasSlots) { $a.='<button class="btn btn-primary generateTimeSlot" data-id="'.$id.'" type="button"><span class="btn-label"><i class="ti-trash"></i></span>Generate</button>'; }
                    else { $a.='<button class="btn btn-warning dropTimeSlot" data-id="'.$id.'" type="button"><span class="btn-label"><i class="ti-trash"></i></span>Drop Slot</button>'; }
                }
                if ($hasSlots) { $a.='<a href="'.e(route('timeslot.viewdetail',encrypt($row->id))).'" class="btn btn-info"><span class="btn-label"><i class="ti-pencil"></i></span>View</a>'; }
                elseif ($this->can('update',$model)) { $a.='<a href="'.e(route('timeslot.edit',encrypt($row->id))).'" class="btn btn-default"><span class="btn-label"><i class="ti-pencil"></i></span>Edit</a>'; }
                if ($this->can('delete',$model) && !$hasSlots) { $a.='<button class="btn btn-danger deleteTimeSlot" data-id="'.$id.'" type="button"><span class="btn-label"><i class="ti-trash"></i></span>Delete</button>'; }
                $cells[]=$a.'</div>'; return $cells;
            },
        ];

        $configs['constrainttype'] = [
            'query' => function (Request $request) { return ConstraintType::query(); },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('constraint_type_name','like',$like)->orWhere('constraint_type_description','like',$like); },
            'order' => [0 => 'constraint_type_name', 1 => 'constraint_type_description', 2 => 'isActive'],
            'format' => function ($row) {
                $id=e(encrypt($row->id));
                $plain=$this->statusCell($row);
                $a='<a href="'.e(route('constrainttype.edit',encrypt($row->id))).'" class="btn btn-default"><span class="btn-label"><i class="ti-pencil"></i></span>Edit</a>';
                $a.='<button class="btn btn-danger deleteConstraintType" data-id="'.$id.'" type="button"><span class="btn-label"><i class="ti-trash"></i></span>Delete</button>';
                return [e($row->constraint_type_name), e($row->constraint_type_description), $plain, $a];
            },
        ];

        $configs['classactivity'] = [
            'query' => function (Request $request) { return ClassActivity::query(); },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('code','like',$like)->orWhere('name','like',$like)->orWhere('description','like',$like); },
            'order' => [0 => 'code', 1 => 'name', 2 => 'description', 3 => 'isActive'],
            'format' => function ($row) {
                $model='classactivity'; $id=e(encrypt($row->id));
                $cells=[e($row->code), e($row->name), e($row->description)];
                if ($this->can('update',$model)) { $cells[]=$this->statusCell($row); }
                $a='';
                if ($this->can('update',$model)) { $a.='<a href="'.e(route('classactivity.edit',encrypt($row->id))).'" class="btn btn-default"><span class="btn-label"><i class="fa fa-pencil"></i></span>Edit</a>'; }
                if ($this->can('delete',$model)) { $a.='<button class="btn btn-danger deleteClassActivity" data-id="'.$id.'" type="button"><span class="btn-label"><i class="fa fa-trash"></i></span>Delete</button>'; }
                $cells[]=$a; return $cells;
            },
        ];

        $configs['teachinglearning'] = [
            'query' => function (Request $request) { return TeachingLearning::with('activity'); },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('name','like',$like)->orWhere('description','like',$like); },
            'order' => [0 => 'name', 1 => 'description', 2 => 'slot_duration', 4 => 'slot_require', 5 => 'isActive'],
            'format' => function ($row) {
                $model='teachinglearning'; $id=e(encrypt($row->id));
                $cells=[e($row->name), e($row->description), e($row->slot_duration), e(optional($row->activity)->name), e($row->slot_require)];
                if ($this->can('update',$model)) { $cells[]=$this->statusCell($row); }
                $a='';
                if ($this->can('update',$model)) { $a.='<a href="'.e(route('teachinglearning.edit',encrypt($row->id))).'" class="btn btn-default"><span class="btn-label"><i class="fa fa-pencil"></i></span>Edit</a>'; }
                if ($this->can('delete',$model)) { $a.='<button class="btn btn-danger deleteTeachingLearning" data-id="'.$id.'" type="button"><span class="btn-label"><i class="fa fa-trash"></i></span>Delete</button>'; }
                $cells[]=$a; return $cells;
            },
        ];

        $configs['status'] = [
            'query' => function (Request $request) { return Status::query(); },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('status_code','like',$like)->orWhere('status_name','like',$like)->orWhere('status_description','like',$like); },
            'order' => [0 => 'status_code', 1 => 'status_name', 2 => 'status_description', 3 => 'isActive'],
            'format' => function ($row) {
                $id=e(encrypt($row->id));
                $plain=$this->statusCell($row);
                $a='<a href="'.e(route('status.edit',encrypt($row->id))).'" class="btn btn-default btn-fill"><span class="btn-label"><i class="ti-pencil"></i>Edit</span></a>';
                $a.='<button class="btn btn-danger btn-fill deleteStatus" data-id="'.$id.'" type="button"><span class="btn-label"><i class="ti-trash"></i>Delete</span></button>';
                return [e($row->status_code), e($row->status_name), e($row->status_description), $plain, $a];
            },
        ];

        $configs['domain'] = [
            'query' => function (Request $request) { return Domain::query(); },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('domain_name','like',$like)->orWhere('domain_description','like',$like); },
            'order' => [0 => 'domain_name', 1 => 'domain_description', 3 => 'isActive'],
            'format' => function ($row) {
                $id=e(encrypt($row->id));
                $plain=$this->statusCell($row);
                $a='<a href="'.e(route('editdomain',encrypt($row->id))).'" class="btn btn-default"><span class="btn-label"><i class="ti-pencil"></i></span>Edit</a>';
                $a.='<button class="btn btn-danger deleteDomain" data-id="'.$id.'" type="button"><span class="btn-label"><i class="ti-trash"></i></span>Delete</button>';
                return [e($row->domain_name), e($row->domain_description), e(getDomainName($row->parent_domain_id)), $plain, $a];
            },
        ];

        $configs['faculty'] = [
            'query' => function (Request $request) { return Faculty::orderBy('faculty_code','asc'); },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('faculty_code','like',$like)->orWhere('faculty_name','like',$like); },
            'order' => [0 => 'faculty_code', 1 => 'faculty_name', 2 => 'isActive'],
            'format' => function ($row) {
                $id=e(encrypt($row->id));
                $plain=$this->statusCell($row);
                $a='<a href="'.e(route('faculty.edit',encrypt($row->id))).'" class="btn btn-default"><span class="btn-label"><i class="ti-pencil"></i></span>Edit</a>';
                $a.='<button class="btn btn-danger deleteFaculty" data-id="'.$id.'" type="button"><span class="btn-label"><i class="ti-trash"></i></span>Delete</button>';
                return [e($row->faculty_code), e($row->faculty_name), $plain, $a];
            },
        ];

        $configs['activitytype'] = [
            'query' => function (Request $request) {
                $q = ActivityType::query()->orderBy('activity_type_display_order','asc');
                $q->when($request->name, fn($x) => $x->where('activity_type_name','LIKE','%'.$request->name.'%'))
                  ->when($request->description, fn($x) => $x->where('activity_type_description','LIKE','%'.$request->description.'%'))
                  ->when($request->display_order, fn($x) => $x->where('activity_type_display_order',$request->display_order))
                  ->when($request->status, fn($x) => $x->where('isActive',$request->status));
                return $q;
            },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('activity_type_name','like',$like)->orWhere('activity_type_description','like',$like); },
            'order' => [0 => 'activity_type_name', 1 => 'activity_type_description', 2 => 'activity_type_display_order', 3 => 'isActive'],
            'format' => function ($row) {
                $model='activitytype'; $id=e(encrypt($row->id));
                $cells=[e($row->activity_type_name), e($row->activity_type_description), e($row->activity_type_display_order)];
                if ($this->can('update',$model)) { $cells[]=$this->statusCell($row); }
                $a='';
                if ($this->can('update',$model)) { $a.='<a href="'.e(route('editacttype',encrypt($row->id))).'" class="btn btn-default btn-fill"><span class="btn-label"><i class="fa fa-pencil"></i>Edit</span></a>'; }
                if ($this->can('delete',$model)) { $a.='<button class="btn btn-danger btn-fill deleteActivityType" data-id="'.$id.'" type="button"><span class="btn-label"><i class="fa fa-trash"></i>Delete</span></button>'; }
                $cells[]=$a; return $cells;
            },
        ];

        $configs['holiday'] = [
            'query' => function (Request $request) { return Holiday::query(); },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('holiday_name','like',$like)->orWhere('holiday_description','like',$like); },
            'order' => [0 => 'holiday_name', 1 => 'holiday_description', 2 => 'isActive'],
            'format' => function ($row) {
                $model='holiday'; $id=e(encrypt($row->id));
                $cells=[e($row->holiday_name), e($row->holiday_description)];
                if ($this->can('update',$model)) { $cells[]=$this->statusCell($row); }
                $a='';
                if ($this->can('update',$model)) { $a.='<a href="'.e(route('editholiday',encrypt($row->id))).'" class="btn btn-default"><span class="btn-label"><i class="fa fa-pencil"></i></span>Edit</a>'; }
                if ($this->can('delete',$model)) { $a.='<button class="btn btn-danger deleteHoliday" data-id="'.$id.'" type="button"><span class="btn-label"><i class="fa fa-trash"></i></span>Delete</button>'; }
                $cells[]=$a; return $cells;
            },
        ];

        $configs['eventowner'] = [
            'query' => function (Request $request) {
                $q = EventOwner::query();
                $q->when($request->name, fn($x) => $x->where('event_owner_name','LIKE','%'.$request->name.'%'))
                  ->when($request->description, fn($x) => $x->where('event_owner_description','LIKE','%'.$request->description.'%'))
                  ->when($request->status, fn($x) => $x->where('isActive',$request->status));
                return $q;
            },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('event_owner_name','like',$like)->orWhere('event_owner_description','like',$like); },
            'order' => [0 => 'event_owner_name', 1 => 'event_owner_description', 2 => 'isActive'],
            'format' => function ($row) {
                $model='eventowner'; $id=e(encrypt($row->id));
                $cells=[e($row->event_owner_name), e($row->event_owner_description)];
                if ($this->can('update',$model)) { $cells[]=$this->statusCell($row); }
                $a='';
                if ($this->can('update',$model)) { $a.='<a href="'.e(route('editeventowner',encrypt($row->id))).'" class="btn btn-default btn-fill"><span class="btn-label"><i class="fa fa-pencil"></i>Edit</span></a>'; }
                if ($this->can('delete',$model)) { $a.='<button class="btn btn-danger btn-fill deleteEventOwner" data-id="'.$id.'" type="button"><span class="btn-label"><i class="fa fa-trash"></i>Delete</span></button>'; }
                $cells[]=$a; return $cells;
            },
        ];

        $configs['studymode'] = [
            'query' => function (Request $request) {
                $q = StudyMode::query();
                $q->when($request->studymodecode, fn($x) => $x->where('study_mode_code','LIKE','%'.$request->studymodecode.'%'))
                  ->when($request->studymodename, fn($x) => $x->where('study_mode_name','LIKE','%'.$request->studymodename.'%'))
                  ->when($request->status, fn($x) => $x->where('isActive',$request->status));
                return $q;
            },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('study_mode_code','like',$like)->orWhere('study_mode_name','like',$like); },
            'order' => [0 => 'study_mode_code', 1 => 'study_mode_name', 2 => 'isActive'],
            'format' => function ($row) {
                $model='studymode'; $id=e(encrypt($row->id));
                $cells=[e($row->study_mode_code), e($row->study_mode_name)];
                if ($this->can('update',$model)) { $cells[]=$this->statusCell($row); }
                $a='';
                if ($this->can('update',$model)) { $a.='<a href="'.e(route('studymode.edit',encrypt($row->id))).'" class="btn btn-default"><span class="btn-label"><i class="fa fa-pencil"></i></span>Edit</a>'; }
                if ($this->can('delete',$model)) { $a.='<button class="btn btn-danger deleteStudyMode" data-id="'.$id.'" type="button"><span class="btn-label"><i class="fa fa-trash"></i></span>Delete</button>'; }
                $cells[]=$a; return $cells;
            },
        ];

        $configs['approvalrole'] = [
            'query' => function (Request $request) { return ApprovalRole::query(); },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('approval_role_name','like',$like)->orWhere('approval_role_description','like',$like); },
            'order' => [0 => 'approval_role_name', 1 => 'approval_role_description', 2 => 'isActive'],
            'format' => function ($row) {
                $id=e(encrypt($row->id));
                $plain=$this->statusCell($row);
                $a='<a href="'.e(route('approvalrole.edit',encrypt($row->id))).'" class="btn btn-default btn-fill"><span class="btn-label"><i class="ti-pencil"></i>Edit</span></a>';
                $a.='<button class="btn btn-danger btn-fill deleteApprovalRole" data-id="'.$id.'" type="button"><span class="btn-label"><i class="ti-trash"></i>Delete</span></button>';
                return [e($row->approval_role_name), e($row->approval_role_description), $plain, $a];
            },
        ];

        $configs['absentreason'] = [
            'query' => function (Request $request) { return AbsentReason::query(); },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('absent_reason_name','like',$like)->orWhere('absent_reason_description','like',$like); },
            'order' => [0 => 'absent_reason_name', 1 => 'absent_reason_description', 2 => 'isActive'],
            'format' => function ($row) {
                $id=e(encrypt($row->id));
                $plain=$this->statusCell($row);
                $a='<a href="'.e(route('absentreason.edit',encrypt($row->id))).'" class="btn btn-default btn-fill"><span class="btn-label"><i class="ti-pencil"></i>Edit</span></a>';
                $a.='<button class="btn btn-danger btn-fill deleteAbsentReason" data-id="'.$id.'" type="button"><span class="btn-label"><i class="ti-trash"></i>Delete</span></button>';
                return [e($row->absent_reason_name), e($row->absent_reason_description), $plain, '<div align="right">'.$a.'</div>'];
            },
        ];

        $configs['batch'] = [
            'query' => function (Request $request) { return Batch::query(); },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('name','like',$like)->orWhere('description','like',$like); },
            'order' => [0 => 'name', 1 => 'description', 2 => 'isActive'],
            'format' => function ($row) {
                $id=e(encrypt($row->id));
                $plain=$this->statusCell($row);
                $a='<a href="'.e(route('batch.edit',encrypt($row->id))).'" class="btn btn-default btn-fill"><span class="btn-label"><i class="ti-pencil"></i>Edit</span></a>';
                $a.='<button class="btn btn-danger btn-fill deleteBatch" data-id="'.$id.'" type="button"><span class="btn-label"><i class="ti-trash"></i>Delete</span></button>';
                return [e($row->name), e($row->description), $plain, $a];
            },
        ];

        $configs['educator'] = [
            'query' => function (Request $request) { return Educator::query(); },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('educator_name','like',$like)->orWhere('educator_description','like',$like); },
            'order' => [0 => 'educator_name', 1 => 'educator_description', 2 => 'isActive'],
            'format' => function ($row) {
                $id=e(encrypt($row->id));
                $plain=$this->statusCell($row);
                $a='<a href="'.e(route('educator.edit',encrypt($row->id))).'" class="btn btn-default btn-fill"><span class="btn-label"><i class="ti-pencil"></i>Edit</span></a>';
                $a.='<button class="btn btn-danger btn-fill deleteEducator" data-id="'.$id.'" type="button"><span class="btn-label"><i class="ti-trash"></i>Delete</span></button>';
                return [e($row->educator_name), e($row->educator_description), $plain, $a];
            },
        ];

        $configs['studentsubject'] = [
            'query' => function (Request $request) { return StudentSubject::with('program','subject'); },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('student_name','like',$like)->orWhere('student_id','like',$like); },
            'order' => [0 => 'student_name', 1 => 'student_id'],
            'format' => function ($row) {
                $id=e(encrypt($row->id));
                $a='<a href="'.e(route('studyplan.edit',encrypt($row->id))).'" class="btn btn-default btn-fill"><span class="btn-label"><i class="ti-pencil"></i>Edit</span></a>';
                $a.='<button class="btn btn-danger btn-fill deleteStudyPlan" data-id="'.$id.'" type="button"><span class="btn-label"><i class="ti-trash"></i>Delete</span></button>';
                return [e($row->student_name), e($row->student_id), e(optional($row->program)->program_name), e(optional($row->subject)->subject_name), $a];
            },
        ];

        $configs['studyplan'] = [
            'query' => function (Request $request) { return StudyPlan::with('program'); },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('study_plan_code','like',$like)->orWhere('study_plan_name','like',$like)->orWhere('study_plan_description','like',$like); },
            'order' => [1 => 'study_plan_code', 2 => 'study_plan_name', 3 => 'study_plan_description', 4 => 'isActive'],
            'format' => function ($row) {
                $id=e(encrypt($row->id));
                $plain=$this->statusCell($row);
                $a='<a href="'.e(route('studyplan.edit',encrypt($row->id))).'" class="btn btn-default btn-fill"><span class="btn-label"><i class="ti-pencil"></i>Edit</span></a>';
                $a.='<button class="btn btn-danger btn-fill deleteStudyPlan" data-id="'.$id.'" type="button"><span class="btn-label"><i class="ti-trash"></i>Delete</span></button>';
                return [e(optional($row->program)->program_name), e($row->study_plan_code), e($row->study_plan_name), e($row->study_plan_description), $plain, $a];
            },
        ];

        $configs['calendarholiday'] = [
            'query' => function (Request $request) {
                $yearId = $this->decodeId($request->input('calendar_id'));
                $q = CalendarHoliday::with('holiday','year');
                if ($yearId === null) { $q->whereRaw('1 = 0'); } else { $q->where('holiday_year_id',$yearId); }
                $q->when($request->name, function ($x) use ($request) {
                    $x->whereHas('holiday', function ($h) use ($request) { $h->where('holiday_name','LIKE','%'.$request->name.'%'); });
                })->when($request->start_date, function ($x) use ($request) {
                    $x->where('holiday_start_date', Carbon::createFromFormat('!d/m/Y', $request->start_date));
                })->when($request->end_date, function ($x) use ($request) {
                    $x->where('holiday_end_date', Carbon::createFromFormat('!d/m/Y', $request->end_date));
                })->when($request->status, fn($x) => $x->where('isActive',$request->status))
                  ->when($request->holidayyearid, fn($x) => $x->where('holiday_year_id',$request->holidayyearid));
                return $q;
            },
            'search' => function ($q, $s) {
                $like='%'.$s.'%';
                $q->whereHas('holiday', function ($h) use ($like) { $h->where('holiday_name','like',$like); })
                  ->orWhereHas('year', function ($y) use ($like) { $y->where('year','like',$like); });
            },
            'order' => [0 => function ($q,$d){ $q->orderByRaw('(SELECT holiday_name FROM holiday WHERE holiday.id = calendar_holiday.holiday_id) '.$d); }, 1 => 'holiday_year_id', 2 => 'holiday_start_date', 3 => 'holiday_end_date', 4 => 'isActive'],
            'format' => function ($row) {
                $model='calendarholiday'; $key=$row->calendar_holiday_id; $id=e(encrypt($key));
                $cells=[
                    e(optional($row->holiday)->holiday_name),
                    e(optional($row->year)->year),
                    e($row->holiday_start_date ? $row->holiday_start_date->format('d-m-Y') : ''),
                    e($row->holiday_end_date ? $row->holiday_end_date->format('d-m-Y') : ''),
                ];
                if ($this->can('update',$model)) { $cells[]=$this->statusCell((object)['id'=>$key,'isActive'=>$row->isActive]); }
                $a='<div class="hope-row-actions">';
                if ($this->can('update',$model)) { $a.='<a href="'.e(route('calendarholiday.edit',encrypt($key))).'" class="btn btn-default btn-fill"><span class="btn-label"><i class="fa fa-pencil"></i>Edit</span></a>'; }
                $cells[]=$a.'</div>'; return $cells;
            },
        ];

        $configs['calendarholidaty'] = [
            'query' => function (Request $request) { return Year::query(); },
            'search' => function ($q, $s) { $q->where('year','like','%'.$s.'%'); },
            'order' => [0 => 'year'],
            'format' => function ($row) {
                $a='<a href="'.e(route('calendarholiday.detail',encrypt($row->id))).'" class="btn btn-default btn-fill"><span class="btn-label"><i class="fa fa-pencil"></i>View</span></a>';
                return [e($row->year), $a];
            },
        ];

        $configs['academicsession'] = [
            'query' => function (Request $request) {
                $q = AcademicSession::with('academicsessiongroup');
                $q->when($request->code, fn($x) => $x->where('academic_session_code','LIKE','%'.$request->code.'%'))
                  ->when($request->name, fn($x) => $x->where('academic_session_name','LIKE','%'.$request->name.'%'))
                  ->when($request->description, fn($x) => $x->where('academic_session_description','LIKE','%'.$request->description.'%'))
                  ->when($request->group, fn($x) => $x->where('academic_session_group_id',$request->group))
                  ->when($request->status, fn($x) => $x->where('isActive',$request->status));
                return $q;
            },
            'search' => function ($q, $s) {
                $like='%'.$s.'%';
                $q->where('academic_session_code','like',$like)->orWhere('academic_session_name','like',$like)->orWhere('academic_session_description','like',$like);
            },
            'order' => [0 => 'academic_session_code', 1 => 'academic_session_name', 2 => 'academic_session_description', 4 => 'start_date', 5 => 'end_date', 6 => 'isActive'],
            'format' => function ($row) {
                $model='academicsession'; $id=e(encrypt($row->id));
                $cells=[
                    e($row->academic_session_code), e($row->academic_session_name), e($row->academic_session_description),
                    e(optional($row->academicsessiongroup)->academic_session_group_name),
                    e($row->start_date ? $row->start_date->format('d-m-Y') : ''),
                    e($row->end_date ? $row->end_date->format('d-m-Y') : ''),
                ];
                if ($this->can('update',$model)) { $cells[]=$this->statusCell($row); }
                $a='<div class="hope-row-actions">';
                if ($this->can('update',$model)) { $a.='<a href="'.e(route('academicsession.edit',encrypt($row->id))).'" class="btn btn-default btn-fill"><span class="btn-label"><i class="fa fa-pencil"></i>Edit</span></a>'; }
                if ($this->can('delete',$model)) { $a.='<button class="btn btn-danger btn-fill deleteAcademicSession" data-id="'.$id.'" type="button"><span class="btn-label"><i class="fa fa-trash"></i>Delete</span></button>'; }
                $cells[]=$a.'</div>'; return $cells;
            },
        ];

        $configs['academicsessiongroup'] = [
            'query' => function (Request $request) { return AcademicSessionGroup::query(); },
            'search' => function ($q, $s) { $q->where('academic_session_group_name','like','%'.$s.'%'); },
            'order' => [0 => 'academic_session_group_name', 1 => 'isActive'],
            'format' => function ($row) {
                $model='academicsessiongroup'; $id=e(encrypt($row->id));
                $cells=[e($row->academic_session_group_name)];
                if ($this->can('update',$model)) { $cells[]=$this->statusCell($row); }
                $a='<div class="hope-row-actions">';
                if ($this->can('update',$model)) { $a.='<a href="'.e(route('academicsessiongroup.edit',encrypt($row->id))).'" class="btn btn-default btn-fill"><span class="btn-label"><i class="fa fa-pencil"></i>Edit</span></a>'; }
                if ($this->can('delete',$model)) { $a.='<button class="btn btn-danger btn-fill deleteAcademicSessionGroup" data-id="'.$id.'" type="button"><span class="btn-label"><i class="fa fa-trash"></i>Delete</span></button>'; }
                $cells[]=$a.'</div>'; return $cells;
            },
        ];

        $configs['activitycalendar'] = [
            'query' => function (Request $request) {
                $calId = $this->decodeId($request->input('calendar_id'));
                $q = AcademicCalendarActivity::with('activityType','eventOwner');
                if ($calId === null) { $q->whereRaw('1 = 0'); } else { $q->where('academic_calendar_id',$calId); }
                $q->when($request->name, fn($x) => $x->where('academic_calendar_activity_name','LIKE','%'.$request->name.'%'))
                  ->when($request->acttype, fn($x) => $x->where('activity_type_id',$request->acttype))
                  ->when($request->start_date, fn($x) => $x->where('start_date', Carbon::createFromFormat('!d/m/Y', $request->start_date)))
                  ->when($request->end_date, fn($x) => $x->where('end_date', Carbon::createFromFormat('!d/m/Y', $request->end_date)));
                return $q;
            },
            'search' => function ($q, $s) {
                $like='%'.$s.'%';
                $q->where('academic_calendar_activity_name','like',$like)
                  ->orWhereHas('activityType', function ($x) use ($like) { $x->where('activity_type_name','like',$like); })
                  ->orWhereHas('eventOwner', function ($x) use ($like) { $x->where('event_owner_name','like',$like); });
            },
            'order' => [0 => 'academic_calendar_activity_name', 2 => 'start_date', 3 => 'end_date'],
            'format' => function ($row) {
                $model='activitycalendar'; $key=$row->academic_calendar_activity_id; $id=e(encrypt($key));
                $canUpdate=$this->can('update',$model);
                $visible='';
                if ($canUpdate) {
                    $visible='<label class="hope-status-switch"><input type="checkbox" class="active-status" id="student_visible" data-key="'.$id.'" name="active_status" '.($row->student_visible=='Y'?'checked':'').'><span>'.($row->student_visible=='Y'?'Visible':'Hidden').'</span></label>';
                }
                $scheduled='';
                if ($canUpdate) {
                    $scheduled='<label class="hope-status-switch"><input type="checkbox" class="active-status" id="active_status" data-key="'.$id.'" name="active_status" '.($row->isActive=='Y'?'checked':'').'><span>'.($row->isActive=='Y'?'Active':'Inactive').'</span></label>';
                }
                $a='';
                if ($canUpdate) { $a.='<a href="'.e(route('activitycalendar.edit',encrypt($key))).'" class="btn btn-default btn-fill btn-sm"><i class="ti-pencil"></i> Edit</a>'; }
                if ($this->can('delete',$model)) { $a.='<button class="btn btn-danger btn-fill btn-sm deleteActivityCalendar" data-id="'.$id.'" type="button"><i class="ti-trash"></i> Delete</button>'; }
                return [
                    e($row->academic_calendar_activity_name),
                    e(optional($row->activityType)->activity_type_name),
                    e($row->start_date ? $row->start_date->format('d-m-Y') : ''),
                    e($row->end_date ? $row->end_date->format('d-m-Y') : ''),
                    e(optional($row->eventOwner)->event_owner_name),
                    '<div style="border-style: solid; border-width: 10px; border-color: '.e($row->text_color).'"></div>',
                    $visible, $scheduled, $a,
                ];
            },
        ];

        $configs['academiccalendar'] = [
            'query' => function (Request $request) { return AcademicCalendar::with('academicSession','year','academicSession.academicsessiongroup'); },
            'search' => function ($q, $s) { $q->where('academic_calendar_name','like','%'.$s.'%'); },
            'order' => [0 => 'academic_calendar_name', 4 => 'updated_at', 5 => 'isActive'],
            'format' => function ($row) {
                $model='academiccalendar'; $key=$row->academic_calendar_id; $id=e(encrypt($key));
                $canUpdate=$this->can('update',$model);
                $cells=[
                    e($row->academic_calendar_name),
                    e(optional($row->academicSession)->academic_session_name),
                    e(optional($row->year)->year),
                    e(optional(optional($row->academicSession)->academicsessiongroup)->academic_session_group_name),
                    e($row->updated_at ? $row->updated_at->format('d M Y - H:m') : ''),
                ];
                if ($canUpdate) { $cells[]=$this->statusCell((object)['id'=>$key,'isActive'=>$row->isActive]); }
                $a='<div class="btn-group"><button type="button" class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button><ul class="dropdown-menu dropdown-menu-right" role="menu">';
                $a.='<li><a href="'.e(route('activitycalendar.viewacademicactivity',encrypt($key))).'" target="_blank">View</a></li>';
                if ($canUpdate) { $a.='<li><a href="'.e(route('academiccalendar.edit',encrypt($key))).'">Edit</a></li>'; }
                if ($this->can('view','activitycalendar')) { $a.='<li><a href="'.e(route('activitycalendar.list',encrypt($key))).'">List of Activity Calendar</a></li>'; }
                $a.='<li><a href="#" id="duplicateAcademicCalendar" data-id="'.$id.'">Duplicate</a></li>';
                $a.='<li><a href="'.e(route('activitycalendar.exportacademiccalendar',encrypt($key))).'">Download Academic Calendar</a></li>';
                $a.='<li><a href="'.e(route('activitycalendar.exportacademicactivitystudent',encrypt($key))).'">Download Student Academic Activity</a></li>';
                $a.='<li><a href="'.e(route('activitycalendar.exportacademicactivity',encrypt($key))).'">Download Activity Calendar</a></li>';
                if ($this->can('delete',$model)) { $a.='<li><a href="#" id="deleteAcademicCalendar" data-id="'.$id.'">Delete with all Activities</a></li>'; }
                $a.='</ul></div>';
                $cells[]=$a; return $cells;
            },
        ];

        $configs['role'] = [
            'query' => function (Request $request) {
                $q = Role::with('permissions');
                $q->when($request->rolename, fn($x) => $x->where('name','LIKE','%'.$request->rolename.'%'))
                  ->when($request->roledescription, fn($x) => $x->where('description','LIKE','%'.$request->roledescription.'%'))
                  ->when($request->status, fn($x) => $x->where('isActive',$request->status));
                return $q;
            },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('name','like',$like)->orWhere('description','like',$like); },
            'order' => [0 => 'name', 1 => 'description', 4 => 'isActive'],
            'format' => function ($row) {
                $model='systemroles';
                $can = function ($perm) {
                    $r = Auth::user()->rolesession;
                    if (!$r) { return false; }
                    try { return $r->hasPermissionTo($perm); } catch (\Throwable $e) { return false; }
                };
                $canUpdate = $this->can('update',$model);
                $canDelete = $this->can('delete',$model);
                $canCreate = $this->can('create',$model);
                $canAccessRights = $can('view-accessrights');
                $canViewUsers = $can('view-users');
                $canClone = $canCreate && $canUpdate;
                $protectedRoleNames = RbacAccess::PROTECTED_ROLES;
                $restrictedRoleNames = ['Admin','HEA Administrator'];
                $isActive = strtoupper((string)$row->isActive) === 'Y';
                $isRestrictedRole = in_array($row->name,$restrictedRoleNames,true);
                $isProtectedRole = in_array($row->name,$protectedRoleNames,true);
                $showEdit = $canUpdate && !$isProtectedRole;
                $showDelete = $canDelete && !$isProtectedRole && !$isRestrictedRole;
                $showSwitch = $canUpdate && !$isProtectedRole;
                $showClone = $canClone;
                $hasRowAction = $showClone || (!$isRestrictedRole && $showEdit) || (!$isRestrictedRole && $canAccessRights) || (!$isRestrictedRole && $showDelete);
                $stats = RbacAccess::coverage($row->permissions->pluck('name')->all());
                $granted = $stats['granted']; $coverage = $stats['percentage']; $components = $stats['covered_components'];
                $totalGrantable = count(RbacAccess::grantablePermissions());
                $totalComponents = RbacAccess::totalComponents();
                $counts = RbacAccess::userCounts([$row->id]);
                $uc = $counts[$row->id] ?? ['active'=>0,'inactive'=>0];
                $id = e(encrypt($row->id));
                $initial = e(strtoupper(substr($row->name,0,1)));
                $roleName = e($row->name);
                $c1 = '<div class="hope-role-name"><span class="hope-role-avatar'.($isProtectedRole?' is-system':'').'">'.$initial.'</span><div class="hope-role-name-text"><strong>'.$roleName.'</strong><small>'.($isProtectedRole?'System role':'Custom role').'</small></div></div>';
                $c2 = '<span class="hope-role-desc">'.e($row->description ?: 'No description').'</span>';
                $c3 = '<div class="hope-role-coverage"><div class="hope-role-coverage-top"><strong>'.$granted.'</strong><span>/ '.$totalGrantable.' permissions</span></div><div class="hope-role-progress" role="presentation"><span style="width: '.$coverage.'%"></span></div><small>'.$components.' of '.$totalComponents.' components &middot; '.$coverage.'%</small></div>';
                if ($canViewUsers) {
                    $c4 = '<div class="hope-role-users"><div class="hope-role-user-stats"><a href="'.e(route('viewuser',['role'=>$row->id,'status'=>'Y'])).'" class="hope-role-user-stat is-active" title="View active users for '.$roleName.'"><strong>'.$uc['active'].'</strong> Active</a><a href="'.e(route('viewuser',['role'=>$row->id,'status'=>'N'])).'" class="hope-role-user-stat is-inactive" title="View inactive users for '.$roleName.'"><strong>'.$uc['inactive'].'</strong> Inactive</a></div><a href="'.e(route('viewuser',['role'=>$row->id])).'" class="hope-role-users-link" title="View all users for '.$roleName.'">View all users <i class="fa fa-arrow-right"></i></a></div>';
                } else {
                    $c4 = '<div class="hope-role-users"><div class="hope-role-user-stats"><span class="hope-role-user-stat is-active"><strong>'.$uc['active'].'</strong> Active</span><span class="hope-role-user-stat is-inactive"><strong>'.$uc['inactive'].'</strong> Inactive</span></div></div>';
                }
                if ($showSwitch) {
                    $c5 = '<label class="hope-status-switch"><input type="checkbox" class="active-status" data-key="'.$id.'" aria-label="Toggle active status for '.$roleName.'" '.($isActive?'checked':'').'><span>'.($isActive?'Active':'Inactive').'</span></label>';
                } else {
                    $c5 = '<span class="hope-status-pill '.($isActive?'is-active':'is-inactive').'"><i class="fa '.($isActive?'fa-check-circle':'fa-minus-circle').'"></i> '.($isActive?'Active':'Inactive').'</span>';
                }
                if ($hasRowAction) {
                    $c6='<div class="hope-row-actions">';
                    if ($showClone) { $c6.='<form class="hope-clone-form" method="POST" action="'.e(route('role.clone')).'">'.csrf_field().'<input type="hidden" name="role_id" value="'.$id.'"><button type="submit" class="btn btn-default" title="Copy this role and its permissions into a new role"><i class="fa fa-files-o"></i> Clone</button></form>'; }
                    if (!$isRestrictedRole && $showEdit) { $c6.='<a href="'.e(route('role.edit',encrypt($row->id))).'" class="btn btn-default"><i class="fa fa-pencil"></i> Edit</a>'; }
                    if (!$isRestrictedRole && $canAccessRights) { $c6.='<a href="'.e(route('role.viewaccessright',encrypt($row->id))).'" class="btn btn-info"><i class="fa fa-key"></i> Access Rights</a>'; }
                    if (!$isRestrictedRole && $showDelete) { $c6.='<button class="btn btn-danger deleteSystemRole" data-id="'.$id.'" type="button"><i class="fa fa-trash"></i> Delete</button>'; }
                    $c6.='</div>';
                } else {
                    $c6='<span class="hope-role-protected"><i class="fa fa-lock"></i> Protected</span>';
                }
                return [$c1,$c2,$c3,$c4,$c5,$c6];
            },
        ];

        $configs['examslot'] = [
            'query' => function (Request $request) { return ExamTimeSlot::query(); },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('name','like',$like)->orWhere('description','like',$like); },
            'order' => [0 => 'name', 1 => 'description', 2 => 'slot_count'],
            'format' => function ($row) {
                $id=e(encrypt($row->id));
                $a='<a href="'.e(route('examslot.edit',encrypt($row->id))).'" class="btn btn-default"><span class="btn-label"><i class="ti-pencil"></i></span>Edit</a>';
                $a.='<button class="btn btn-danger deleteExamTimeSlot" data-id="'.$id.'" type="button"><span class="btn-label"><i class="ti-trash"></i></span>Delete</button>';
                return [e($row->name), e($row->description), '<span style="display:block" class="text-center">'.e($row->slot_count).'</span>', '<div align="right">'.$a.'</div>'];
            },
        ];

        $configs['examinationschedule'] = [
            'query' => function (Request $request) { return Examination::with('examtimeslot'); },
            'search' => function ($q, $s) { $like='%'.$s.'%'; $q->where('name','like',$like)->orWhere('description','like',$like); },
            'order' => [0 => 'name', 1 => 'description', 3 => 'start_date', 4 => 'end_date'],
            'format' => function ($row) {
                $key=$row->examinations_id; $id=e(encrypt($key));
                $a='<div class="btn-group"><button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button><ul class="dropdown-menu" role="menu">';
                $a.='<li><a href="#" onclick="generateTimeSlot(\''.e(encrypt($key)).'\')">Generate</a></li>';
                $a.='<li><a href="#" onclick="dropTimeSlot(\''.e(encrypt($key)).'\')">Drop</a></li>';
                $a.='<li><a href="'.e(route('examinationschedule.viewfullcalendar',encrypt($key))).'">Calendar</a></li>';
                $a.='<li><a href="'.e(route('examinationschedule.exportexamtimetable',encrypt($key))).'">Export</a></li>';
                $a.='<li><a href="'.e(route('examinationschedule.edit',encrypt($key))).'">Edit</a></li>';
                $a.='<li><a href="#" onclick="deleteTimetable(\''.e(encrypt($key)).'\')">Delete</a></li>';
                $a.='</ul></div>';
                return [
                    e($row->name), e($row->description), e(optional($row->examtimeslot)->name),
                    e($row->start_date ? $row->start_date->format('d-m-Y') : ''),
                    e($row->end_date ? $row->end_date->format('d-m-Y') : ''), $a,
                ];
            },
        ];

        return $configs;
    }
}
