<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    //
    public function __invoke(Request $request)
    {
        // ...
        return view('dashboard'/*, [
            'place' => $place,
            'weather' => $weather
        ]*/);
    }
}
