<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected function datatableLength($request)
    {
        $length = (int) $request->input('length', 10);

        return $length > 0 ? $length : 10;
    }

    protected function datatableStart($request)
    {
        $start = (int) $request->input('start', 0);

        return $start > 0 ? $start : 0;
    }
}
