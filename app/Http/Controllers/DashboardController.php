<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class DashboardController extends Controller
{
    public function admin()
    {
        return Inertia::render('Admin/Dashboard');
    }

    public function employee()
    {
        return Inertia::render('Employee/Dashboard');
    }
}
