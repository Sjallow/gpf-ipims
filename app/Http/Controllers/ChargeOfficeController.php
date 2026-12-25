<?php

namespace App\Http\Controllers;

use App\Models\PoliceStation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChargeOfficeController extends Controller
{
    public function index(Request $request): View
    {
        $stations = PoliceStation::query()
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'status']);

        $selectedStationId = $request->integer('station');
        $selectedStation = $stations->firstWhere('id', $selectedStationId);

        return view('charge-office.index', compact('stations', 'selectedStation'));
    }
}
