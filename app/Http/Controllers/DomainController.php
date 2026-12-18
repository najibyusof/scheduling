<?php

namespace App\Http\Controllers;

use App\Domain;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Validator;

class DomainController extends Controller
{
    //
    public function index()
    {
        $domains = Domain::all();
        return view('domain.viewDomain',compact('domains'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Domain  $domain
     * @return \Illuminate\Http\Response
     */

    public function edit($id)
    {
        $domain = Domain::find(decrypt($id));
        $parentDomains = Domain::all();
        return view('domain.editDomain',compact('domain','parentDomains'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\ActivityType  $activityType
     * @return \Illuminate\Http\Response
     */

    public function destroy(Request $request)
    {
        $domain = Domain::find(decrypt($request->id));

        try {

            $domain->delete();
            session(['successStatus' => 'Successfully remove domain']);
            return response()->json(array('success' => true));

        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to delete.'],
            ), 422);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
    	$parentDomains = Domain::all();
        return view('domain.createDomain',compact('parentDomains'));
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
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $domain = new Domain;
        $domain->domain_name = $request->name;
        $domain->domain_description = $request->description;
        $domain->parent_domain_id = $request->parent;
        $domain->save();
        session(['successStatus' => 'Successfully add domain']);
        return response()->json(array('success' => true));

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
        $validationRule = [
            'name' => 'required',
            'description' => 'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $domain = Domain::find(decrypt($id));
        $domain->domain_name = $request->name;
        $domain->domain_description = $request->description;
        $domain->parent_domain_id = $request->parent;
        $domain->save();
        session(['successStatus' => 'Successfully update domain']);
        return response()->json(array('success' => true));
        
    }

    public function updateStatus(Request $request)
    {
        $domain = Domain::find(decrypt($request->id));
        $domain->isActive = $request->status;

        try {
                $domain->save();
                session(['successStatus' => 'Successfully update status']);
                return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to update status.'],
            ), 422);
        }
    }
}
