<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleApiController extends Controller
{
    //

    public function getData()
    {
        $data = Schedule::latest()->get();

        return response()->json([
            'data' => $data,
            'status' => 200
        ]);
    }
}
