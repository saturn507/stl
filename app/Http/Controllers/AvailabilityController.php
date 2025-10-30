<?php

namespace App\Http\Controllers;

use App\Services\SlotService;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    public function allSlots(Request $request)
    {
        $allSlots = SlotService::availabilitySlots();

        return response()->json($allSlots);
    }
}
