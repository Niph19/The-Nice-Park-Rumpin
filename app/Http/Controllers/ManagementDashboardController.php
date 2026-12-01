<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagementDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('management.dashboard', ['user' => $request->user()]);
    }
}
