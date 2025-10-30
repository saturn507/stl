<?php

namespace App\Http\Controllers;

use App\Models\Slot;
use App\Services\SlotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HoldController extends Controller
{
    public function createHold(Request $request, $id)
    {
        $data['idempotency_key'] = $request->header('Idempotency-Key', false);
        $data['slot_id'] = (int)$id;

        $validator = Validator::make($data,
            [
                'idempotency_key' => 'required',
                'slot_id' => 'required|exists:slots,slot_id'
            ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $createdHold = SlotService::createHold($data);

        if (is_null($createdHold)) {
            return response('Conflict!', 409);
        }

        return response()->json($createdHold);
    }

    public function confirmHold(Request $request, $id)
    {
        $data['idempotency_key'] = $request->header('Idempotency-Key', false);
        $data['hold_id'] = (int) $id;

        $validator = Validator::make($data,
            [
                'idempotency_key' => 'required',
                'hold_id' => 'required|exists:holds,id'
            ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $confirmHold = SlotService::confirmHold($data);

        if (is_null($confirmHold)) {
            return response('Conflict!', 409);
        }

        return response()->json($confirmHold);
    }

    public function cancelledHold(Request $request, $id)
    {
        $data['idempotency_key'] = $request->header('Idempotency-Key', false);
        $data['hold_id'] = (int)$id;

        $validator = Validator::make($data,
            [
                'idempotency_key' => 'required',
                'hold_id' => 'required|exists:holds,id'
            ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $cancelledHold = SlotService::cancelledHold($data);

        if (is_null($cancelledHold)) {
            return response('Холды живут 5 минут (фоновую очистку можно не реализовывать).', 404);
        }

        return response()->json($cancelledHold);
    }
}
