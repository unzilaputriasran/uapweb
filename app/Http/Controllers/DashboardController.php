<?php

namespace App\Http\Controllers;

use App\Models\Coffee;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCoffee = Coffee::count();
        $totalStock  = Coffee::sum('stock');
        $totalMenu   = Coffee::distinct('name')->count('name');

        return view('dashboard', compact(
            'totalCoffee',
            'totalStock',
            'totalMenu'
        ));
    }
}
