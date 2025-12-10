<?php

namespace App\Http\Controllers;

use App\Http\Repositories\ShiftRepository;
use App\Http\Requests\AddUserToShiftRequest;
use App\Http\Requests\CreateShiftRequest;
use App\Http\Resources\AddUserToShiftResource;
use App\Http\Resources\CreateRoleResource;
use App\Http\Resources\CreateShiftResource;
use App\Http\Resources\ErrorResource;
use App\Http\Resources\GetAllShiftOrdersResource;
use App\Http\Resources\OpenOrCloseShiftRecource;
use App\Models\WorkShiftUsers;

class ShiftController extends Controller
{
    public function __construct(
        private readonly ShiftRepository $shift
    ) {
    }
    public function store(CreateShiftRequest $req)
    {
        $validated = $req->validated();

        $shift = $this->shift->store($validated);

        return new CreateShiftResource($shift);
    }

    public function open($id)
    {
        $shift = $this->shift->open($id);

        return is_array($shift)
            ? new ErrorResource($shift['status'], $shift['error'])
            : new OpenOrCloseShiftRecource($shift);
    }

    public function close($id)
    {
        $shift = $this->shift->close($id);

        return is_array($shift)
            ? new ErrorResource($shift['status'], $shift['error'])
            : new OpenOrCloseShiftRecource($shift);
    }

    public function addWorkerToShift(AddUserToShiftRequest $req, $shiftId)
    {
        $validated = $req->validated();
        $addedWorker = WorkShiftUsers::addToShift($shiftId, $validated['user_id']);

        return is_array($addedWorker)
            ? new ErrorResource($addedWorker['status'], $addedWorker['error'])
            : new AddUserToShiftResource($addedWorker);
    }

    public function getShiftOrders($id)
    {
        $orders = $this->shift->getShiftOrders($id);

        return is_array($orders)
            ? new ErrorResource($orders['status'], $orders['error'])
            : new GetAllShiftOrdersResource($orders);
    }
}
