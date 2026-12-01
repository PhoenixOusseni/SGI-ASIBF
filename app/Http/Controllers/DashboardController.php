<?php

namespace App\Http\Controllers;

use App\Support\TableauBord;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'groups' => config('sgi.groups'),
            'modules' => config('sgi.modules'),
            'bord' => TableauBord::donnees(),
        ]);
    }
}
